<?php

/**
 * @file
 * Merges the per-unit JUnit files of one php.sh run into one report.
 *
 * Usage: php scripts/test/merge-junit.php <run dir> <report path> [--filtered] [--fail-on-skipped]
 *
 * The run dir holds units/<id>.unit (the unit's name, written when it
 * starts), units/<id>.rc ("<unit> <rc> <seconds>", written when it ends),
 * units/<id>.xml (PHPUnit's own JUnit file) and units/<id>.log.
 *
 * The report keeps PHPUnit's own testsuite elements as they are, so the
 * classname and file attributes stay what PHPUnit wrote. A unit that left no
 * readable XML, or ended non-zero with nothing counted red, still shows up as
 * one error that names the unit, so a crash or a time limit is never silent.
 *
 * With --filtered the caller gave its own test filter, and a unit that ran no
 * test under it is simply left out. Without it, a unit that ran no test is red.
 *
 * Prints one line per red unit and one totals line. Exits 1 when any unit is
 * red or when no test ran at all, otherwise 0.
 */

if ($argc < 3) {
  fwrite(STDERR, "usage: php merge-junit.php <run dir> <report path> [--filtered] [--fail-on-skipped]\n");
  exit(2);
}

$run_dir = rtrim($argv[1], '/');
$report_path = $argv[2];
$filtered = in_array('--filtered', array_slice($argv, 3), TRUE);
// With --fail-on-skipped a skipped or incomplete test is red, as CI wants it.
$fail_on_skipped = in_array('--fail-on-skipped', array_slice($argv, 3), TRUE);

$counters = ['tests', 'assertions', 'failures', 'errors', 'skipped', 'warnings'];

/**
 * Returns the last lines of a file, or a note when it cannot be read.
 */
function last_lines(string $path, int $count): string {
  $text = @file_get_contents($path);
  if ($text === FALSE) {
    return '(no log at ' . $path . ')';
  }
  $lines = explode("\n", rtrim($text));
  return implode("\n", array_slice($lines, -$count));
}

/**
 * Returns the first line of the first failure or error text in a unit's XML.
 */
function first_problem(?DOMDocument $doc, string $log): string {
  if ($doc) {
    $xpath = new DOMXPath($doc);
    foreach ($xpath->query('//failure|//error') as $node) {
      foreach (preg_split('/\R/', trim($node->textContent)) as $line) {
        // PHPUnit starts a failure text with "Class::method": not the reason.
        if (trim($line) !== '' && !preg_match('/^\S+::\S+$/', trim($line))) {
          return trim($line);
        }
      }
    }
  }
  $text = @file_get_contents($log);
  if ($text !== FALSE && preg_match('/^(PHP (?:Fatal|Parse) error:.*|Fatal error:.*|There w(?:as|ere) \d+ (?:error|failure).*)$/mi', $text, $m)) {
    return trim($m[1]);
  }
  // A test can pass every check and still end red, because a PHP warning, a
  // notice or a risky test counts as a failure. PHPUnit 11 says so in its log
  // only: a heading, then "1) <file:line or test>" and the message.
  if ($text !== FALSE && preg_match('/^((?:\d+ tests? triggered \d+ |There (?:was|were) \d+ )(?:[\w ]*\b)?(?:warning|notice|error|risky test)s?):\s+1\) (.+)\R\s*(.*)$/mi', $text, $m)) {
    return trim($m[1]) . ': ' . trim($m[3]) . ' (' . trim($m[2]) . ')';
  }
  return 'no error text found';
}

$out = new DOMDocument('1.0', 'UTF-8');
$out->formatOutput = TRUE;
$root = $out->createElement('testsuites');
$out->appendChild($root);

$totals = array_fill_keys($counters, 0) + ['time' => 0.0, 'units' => 0, 'deprecations' => 0, 'wall' => 0];
$red_lines = [];

$unit_files = glob($run_dir . '/units/*.unit') ?: [];
sort($unit_files);

foreach ($unit_files as $unit_file) {
  $stem = substr($unit_file, 0, -5);
  $unit = trim((string) file_get_contents($unit_file));
  $log = $stem . '.log';

  $rc = NULL;
  $wall = 0;
  if (is_file($stem . '.rc')) {
    $parts = preg_split('/\s+/', trim((string) file_get_contents($stem . '.rc')));
    if (count($parts) >= 3) {
      $rc = (int) $parts[1];
      $wall = (int) $parts[2];
    }
  }

  // Deprecation notices are counted from the log, not failed on.
  $log_text = @file_get_contents($log);
  $deprecations = 0;
  if ($log_text !== FALSE && preg_match_all('/Remaining (?:self |direct |indirect )?deprecation notices \((\d+)\)/', $log_text, $m)) {
    $deprecations = array_sum(array_map('intval', $m[1]));
  }

  // PHPUnit's own file. A missing or broken one is read as "no suites".
  $doc = NULL;
  $suites = [];
  if (is_file($stem . '.xml')) {
    $doc = new DOMDocument();
    $previous = libxml_use_internal_errors(TRUE);
    $loaded = $doc->load($stem . '.xml');
    libxml_clear_errors();
    libxml_use_internal_errors($previous);
    if ($loaded && $doc->documentElement) {
      if ($doc->documentElement->nodeName === 'testsuite') {
        $suites[] = $doc->documentElement;
      }
      else {
        foreach ($doc->documentElement->childNodes as $child) {
          if ($child instanceof DOMElement && $child->nodeName === 'testsuite') {
            $suites[] = $child;
          }
        }
      }
    }
    else {
      $doc = NULL;
    }
  }

  $unit_counts = array_fill_keys($counters, 0);
  $unit_time = 0.0;
  foreach ($suites as $suite) {
    foreach ($counters as $key) {
      $unit_counts[$key] += (int) $suite->getAttribute($key);
    }
    $unit_time += (float) $suite->getAttribute('time');
  }

  // A filter the caller gave can match nothing in some files: not an error,
  // as long as PHPUnit wrote its file and said so. A unit that stopped before
  // that stays in, and is red below.
  $no_match = $doc !== NULL && $log_text !== FALSE && strpos($log_text, 'No tests executed!') !== FALSE;
  if ($filtered && $rc === 0 && $no_match && $unit_counts['tests'] === 0) {
    continue;
  }

  $totals['units']++;
  $totals['wall'] += $wall;
  $totals['deprecations'] += $deprecations;

  $reason = '';
  $synthesize = FALSE;
  if ($rc === NULL) {
    $reason = 'did not finish';
    $synthesize = TRUE;
  }
  elseif (!$suites) {
    $reason = 'left no readable JUnit file';
    $synthesize = TRUE;
  }
  elseif ($rc !== 0 && $unit_counts['failures'] === 0 && $unit_counts['errors'] === 0) {
    $reason = 'ended with a non-zero status and no failed test';
    $synthesize = TRUE;
  }

  foreach ($suites as $suite) {
    $root->appendChild($out->importNode($suite, TRUE));
  }

  if ($synthesize) {
    $suite = $out->createElement('testsuite');
    $suite->setAttribute('name', $unit);
    $suite->setAttribute('tests', '1');
    $suite->setAttribute('assertions', '0');
    $suite->setAttribute('failures', '0');
    $suite->setAttribute('errors', '1');
    $suite->setAttribute('skipped', '0');
    $suite->setAttribute('time', (string) $wall);
    $case = $out->createElement('testcase');
    $case->setAttribute('name', $unit);
    $case->setAttribute('classname', $unit);
    $case->setAttribute('assertions', '0');
    $case->setAttribute('time', (string) $wall);
    $message = sprintf("Unit %s %s (rc=%s, %d seconds). First problem: %s. Log: %s\n%s", $unit, $reason, $rc === NULL ? 'none' : $rc, $wall, first_problem(NULL, $log), $log, last_lines($log, 40));
    $error = $out->createElement('error');
    $error->setAttribute('type', 'UnitError');
    $error->appendChild($out->createTextNode($message));
    $case->appendChild($error);
    $suite->appendChild($case);
    $root->appendChild($suite);
    $unit_counts['tests'] += 1;
    $unit_counts['errors'] += 1;
  }

  foreach ($counters as $key) {
    $totals[$key] += $unit_counts[$key];
  }
  $totals['time'] += $unit_time;

  $red = $synthesize || $unit_counts['failures'] > 0 || $unit_counts['errors'] > 0 || $rc !== 0 || $unit_counts['tests'] === 0
    || ($fail_on_skipped && $unit_counts['skipped'] > 0);
  if ($red) {
    $problem = $synthesize && !$suites ? $reason : first_problem($doc, $log);
    if (!$synthesize && $unit_counts['tests'] === 0) {
      $problem = 'ran no test';
    }
    $red_lines[] = sprintf('  RED rc=%s %ds %d tests %d fail %d err  %s  -- %s', $rc === NULL ? '?' : $rc, $wall, $unit_counts['tests'], $unit_counts['failures'], $unit_counts['errors'], $unit, $problem);
  }
}

// The count PHPUnit's own parsers check is the number of testcase elements,
// so the root carries that number rather than a sum of attributes.
$xpath = new DOMXPath($out);
$root->setAttribute('tests', (string) $xpath->query('//testcase')->length);
foreach (array_diff($counters, ['tests']) as $key) {
  $root->setAttribute($key, (string) $totals[$key]);
}
$root->setAttribute('time', sprintf('%.6f', $totals['time']));

@mkdir(dirname($report_path), 0777, TRUE);
// Written beside the report and then renamed, so a half-written report never
// stands where the caller looks; a failed write is a failed run.
$partial = $report_path . '.partial';
$xml = $out->saveXML();
if ($xml === FALSE || @file_put_contents($partial, $xml) !== strlen($xml) || !@rename($partial, $report_path)) {
  @unlink($partial);
  fwrite(STDERR, "merge-junit: could not write $report_path\n");
  exit(1);
}

foreach ($red_lines as $line) {
  echo $line, "\n";
}
printf("php tests: %d units, %d tests, %d assertions, %d failures, %d errors, %d skipped, %d deprecation notices, %ds summed unit time\n",
  $totals['units'], $xpath->query('//testcase')->length, $totals['assertions'], $totals['failures'], $totals['errors'], $totals['skipped'], $totals['deprecations'], $totals['wall']);

if ($red_lines) {
  exit(1);
}
if ($xpath->query('//testcase')->length === 0) {
  echo "No test ran.\n";
  exit(1);
}
exit(0);
