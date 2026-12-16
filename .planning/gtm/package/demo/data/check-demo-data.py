#!/usr/bin/env python3
"""Validate the four private demo data folders without booting Drupal.

Requires Python 3 and the already available PyYAML package; installs nothing.
Run from any directory. --root selects a copy for checking or a negative probe.
The original Markdown packs and guide source must stay beside the data directory.
"""
import argparse
from collections import Counter
from pathlib import Path
import re
import sys
import uuid

import yaml

EXPECTED = {
    'lantern-row': (23, 400, 19, 4, 'WILLOW-HOUSE-DEMO-CONTENT.md'),
    'maple-street': (20, 964, 20, 5, 'MAPLE-STREET-DEMO-CONTENT.md'),
    'mallow-bend': (24, 976, 20, 6, 'MARKET-DEMO-CONTENT.md'),
    'thawfest': (20, 976, 9, 6, 'GATHERING-DEMO-CONTENT.md'),
}
NATIVE = {'user', 'group', 'topic', 'event', 'event-enrollment', 'post',
          'comment', 'quick-poll', 'private-message'}
ADAPTER = {'decisions', 'fund-history', 'imports', 'guides', 'group-rules',
           'poll-state', 'post-state', 'like-counts'}


class Invalid(ValueError):
    pass


def require(ok, message):
    if not ok:
        raise Invalid(message)


class UniqueKeys(yaml.SafeLoader):
    """A duplicate YAML key must not disappear before UUID validation."""


def mapping(loader, node, deep=False):
    result = {}
    for key_node, value_node in node.value:
        key = loader.construct_object(key_node, deep=deep)
        require(key not in result, f'duplicate YAML key {key!r} at line {key_node.start_mark.line + 1}')
        result[key] = loader.construct_object(value_node, deep=deep)
    return result


UniqueKeys.add_constructor(yaml.resolver.BaseResolver.DEFAULT_MAPPING_TAG, mapping)


def valid_uuid(value):
    try:
        parsed = uuid.UUID(value)
        return str(parsed) == value and parsed.version == 4
    except (ValueError, TypeError, AttributeError):
        return False


def check(root):
    packs = Path(__file__).resolve().parent.parent
    guide = (packs.parent / 'USING-THIS-SITE-1112.md').read_text()
    guide_titles = set(re.findall(r'^### P\d+ — ([^\n]+)', guide, re.M))
    sites, definitions = {}, {}
    file_count = 0

    def register(value, site, kind, path):
        if isinstance(value, dict):
            if 'uuid' in value:
                ident = value['uuid']
                require(valid_uuid(ident), f'{path}: invalid fresh UUID')
                require(ident not in definitions, f'{path}: duplicate UUID {ident}')
                subtype = ('response' if 'person' in value and 'choice' in value else
                           'fund-row' if 'what_for' in value and 'amount' in value else
                           'message' if 'message' in value and 'uid' in value else kind)
                definitions[ident] = (site, subtype, value)
            if 'source' in value:
                source = value['source']
                expected_pack = EXPECTED[site][4]
                require(source.get('pack') == expected_pack, f'{path}: source pack mismatch')
                limits = source.get('lines', [])
                total = len((packs / expected_pack).read_text().splitlines())
                require(len(limits) == 2 and all(type(n) is int for n in limits)
                        and 1 <= limits[0] <= limits[1] <= total, f'{path}: source line range')
            for nested in value.values():
                register(nested, site, kind, path)
        elif isinstance(value, list):
            for nested in value:
                register(nested, site, kind, path)

    actual_sites = {p.name for p in root.iterdir() if p.is_dir()}
    require(actual_sites == set(EXPECTED), 'site folder set differs from the four expected sites')
    for site in EXPECTED:
        folder = root / site
        require((folder / 'SHAPE.md').is_file(), f'{site}: SHAPE.md missing')
        paths = sorted(folder.rglob('*.yml')) + sorted(folder.rglob('*.yaml'))
        expected_paths = {Path('entity') / (k + '.yml') for k in NATIVE} | {Path(k + '.yml') for k in ADAPTER}
        require({p.relative_to(folder) for p in paths} == expected_paths, f'{site}: missing or unexpected data file')
        by_kind = {}
        for path in paths:
            file_count += 1
            kind = path.stem
            try:
                records = yaml.load(path.read_text(), Loader=UniqueKeys)
            except (yaml.YAMLError, Invalid) as exc:
                raise Invalid(f'{path}: YAML parse failed: {exc}') from exc
            require(isinstance(records, dict), f'{path}: UUID-keyed mapping required')
            for ident, record in records.items():
                require(isinstance(record, dict) and record.get('uuid') == ident, f'{path}: key/uuid mismatch')
                register(record, site, kind, path)
            by_kind[kind] = records
        sites[site] = by_kind

    def reference(site, value, kind):
        require(value in definitions and definitions[value][0] == site
                and definitions[value][1] in kind.split('/'), f'{site}: missing {kind} reference {value}')

    def person(site, value):
        reference(site, value, 'user')

    for site, data in sites.items():
        page_target, ending_target, people_target, groups_target, source_pack = EXPECTED[site]
        require(len(data['user']) == people_target and len(data['group']) == groups_target, f'{site}: people/group count')
        for row in data['user'].values():
            require(re.fullmatch(r'[a-z0-9][a-z0-9._+-]*@example\.invalid', row.get('mail', '')), f'{site}: non-example.invalid address')
        for row in data['group'].values():
            person(site, row['uid'])
            for ident in row['members'] + row['managers']:
                person(site, ident)
            require(len(row['members']) == len(set(row['members'])) and set(row['managers']) <= set(row['members']), f'{site}: duplicate member or nonmember manager')
            require(row['field_flexible_group_visibility'] in {'public', 'community', 'members'}
                    and row['field_group_allowed_join_method'] in {'direct', 'added', 'request'}, f'{site}: group visibility/joining')
        for kind in ['topic', 'event', 'post', 'quick-poll']:
            for row in data[kind].values():
                reference(site, row['group'], 'group')
                person(site, row['uid'])
                if kind in {'topic', 'event'}:
                    vis = row['field_content_visibility']
                    require(vis in data['group'][row['group']]['field_group_allowed_visibility'], f'{site}: item audience outside group settings')
                elif kind == 'post':
                    vis = {1: 'public', 2: 'community', 3: 'group'}.get(row['field_visibility'])
                    require(vis in data['group'][row['group']]['field_group_allowed_visibility'], f'{site}: post audience outside group settings')
        for row in data['topic'].values():
            require(bool(row['title'].strip()) and bool(row['body'].strip()), f'{site}: empty library title/body')
        for row in data['event-enrollment'].values():
            person(site, row['uid'])
            person(site, row['field_account'])
            reference(site, row['field_event'], 'event')
            require(row['uid'] == row['field_account'] and row['field_enrollment_status'] == 1, f'{site}: enrollment identity/status')
        enrollments = [(r['field_event'], r['uid']) for r in data['event-enrollment'].values()]
        require(len(enrollments) == len(set(enrollments)), f'{site}: duplicate event enrollment')
        for row in data['comment'].values():
            person(site, row['uid'])
            reference(site, row['entity_id'], 'post' if row['entity_type'] == 'post' else 'topic/event')
        for row in data['quick-poll'].values():
            require(row['uid'] in data['group'][row['group']]['members'], f'{site}: nonmember poll asker')
            seen = []
            for answer in row['answers']:
                person(site, answer['uid'])
                require(answer['uid'] in data['group'][row['group']]['members'], f'{site}: nonmember poll answer')
                require(type(answer['choice']) is int and 0 <= answer['choice'] < len(row['choices']), f'{site}: poll choice')
                seen.append(answer['uid'])
            require(len(seen) == len(set(seen)), f'{site}: duplicate poll answer')
        for row in data['private-message'].values():
            for ident in row['members']:
                person(site, ident)
            for message in row['messages']:
                person(site, message['uid'])
                require(message['uid'] in row['members'], f'{site}: nonparticipant message')
        for kind in ['imports', 'guides', 'decisions', 'fund-history', 'group-rules']:
            for row in data[kind].values():
                reference(site, row['group'], 'group')
                if kind in {'imports', 'guides'}:
                    require(row['visibility'] in data['group'][row['group']]['field_group_allowed_visibility'], f'{site}: deferred page audience outside group settings')
        titles = [r['title'] for kind in ['topic', 'imports', 'guides'] for r in data[kind].values()]
        require(len(titles) == page_target and len(set(titles)) == page_target, f'{site}: page count differs from pack total {page_target}')
        require(len(data['imports']) == 1 and len(data['guides']) == 8, f'{site}: import/guide page count')
        require(all(r['title'] in guide_titles and 'body' not in r for r in data['guides'].values()), f'{site}: guide title/body contract')
        for row in data['imports'].values():
            require(row['url'].startswith('https://en.wikipedia.org/wiki/') and 'body' not in row, f'{site}: import URL/body contract')
        for row in data['decisions'].values():
            person(site, row['raised_by'])
            for ident in row['opening_roster']:
                person(site, ident)
            responders = []
            counts = Counter()
            for response in row['responses']:
                person(site, response['person'])
                require(response['choice'] in {'agree', 'stand_aside', 'block', 'no_response'}, f'{site}: decision choice')
                require(response['choice'] != 'block' or bool(response['note'].strip()), f'{site}: block without reason')
                responders.append(response['person'])
                counts[response['choice']] += 1
            require(len(responders) == len(set(responders)) and set(responders) == set(row['opening_roster']), f'{site}: decision roster/response mismatch')
            if row['replaces']:
                reference(site, row['replaces'], 'decisions')
            passes = counts['agree'] > 0 and counts['block'] == 0 and len(responders) - counts['no_response'] >= row['minimum_responses']
            require((row['state'] != 'agreed' or passes) and (row['state'] != 'not_agreed' or not passes)
                    and (row['state'] != 'open' or row['closes_day'] > 0), f'{site}: inconsistent decision state')
        require(len(data['fund-history']) == 1, f'{site}: fund count')
        fund = next(iter(data['fund-history'].values()))
        require(fund['asset_name'] == 'Practice Money' and fund['symbol'] == 'PRACTICE' and fund['has_real_value'] is False, f'{site}: fund asset')
        for ident in fund['approvers']:
            person(site, ident)
        history = fund['history']
        require(bool(history) and history[0]['status'] == 'opening'
                and type(history[0]['amount']) is int and history[0]['amount'] == 1000,
                f'{site}: fund must receive 1000 PRACTICE once at creation')
        require(all(row['status'] in {'paid', 'pending'} and type(row['amount']) is int
                    and row['amount'] < 0 for row in history[1:]),
                f'{site}: no later incoming amount or second creation grant is allowed')
        balance = 0
        for row in fund['history']:
            require(type(row['amount']) is int and row['status'] in {'opening', 'received', 'paid', 'pending'}, f'{site}: ledger amount/status')
            if row['status'] != 'pending':
                balance += row['amount']
            require(row['balance'] == balance, f'{site}: ledger running balance')
            if row['decision']:
                reference(site, row['decision'], 'decisions')
                decision = data['decisions'][row['decision']]
                require(decision['group'] == fund['group'] and decision['state'] == 'agreed'
                        and decision['title'] == row['decision_title'], f'{site}: paid decision link')
            for ident in row['approvals']:
                person(site, ident)
                require(ident in fund['approvers'], f'{site}: approval by nonapprover')
        require(balance == fund['ending_balance'] == ending_target, f'{site}: ledger does not end at {ending_target} PRACTICE')
        pending = sum(row['amount'] for row in history if row['status'] == 'pending')
        require(fund['pending_if_paid_balance'] == (balance + pending if pending else None),
                f'{site}: pending payment projection')
        for row in data['group-rules'].values():
            for ident in row['rule_pages']:
                reference(site, ident, 'topic')
            for text in row['rules_text']:
                reference(site, text['page'], 'topic')
                require(text['body_html'] == data['topic'][text['page']]['body'], f'{site}: changed rules text')
            for ident in row['sample_decisions']:
                reference(site, ident, 'decisions')
        for row in data['poll-state'].values():
            reference(site, row['poll'], 'quick-poll')
            require(row['state'] in {'open', 'closed', 'unspecified'}, f'{site}: poll state')
            for ident in row['unanswered']:
                person(site, ident)
        for kind, field in [('post-state', 'post'), ('like-counts', 'entity')]:
            for row in data[kind].values():
                reference(site, row[field], 'post')
        print(f'PASS {site}: people={people_target} groups={groups_target} pages={page_target} '
              f'(topics={len(data["topic"])} imports=1 guides=8) fund={balance} PRACTICE')
    print(f'PASS all: {file_count} YAML files, {len(definitions)} unique UUID definitions; references, '
          'example.invalid mail, page totals, decision rosters and ledgers valid; '
          'each fund receives 1000 PRACTICE once at creation, with no later income')


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--root', type=Path, default=Path(__file__).resolve().parent)
    args = parser.parse_args()
    try:
        check(args.root)
    except (Invalid, OSError, KeyError, TypeError, ValueError) as exc:
        print(f'FAIL: {exc}', file=sys.stderr)
        return 1
    return 0


if __name__ == '__main__':
    raise SystemExit(main())
