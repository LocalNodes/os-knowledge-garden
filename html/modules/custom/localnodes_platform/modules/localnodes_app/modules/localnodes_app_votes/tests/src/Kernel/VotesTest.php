<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_app_votes\Kernel;

use Drupal\group\PermissionScopeInterface;
use Drupal\localnodes_app\InvalidInput;
use Drupal\localnodes_app_votes\Votes;
use Drupal\safe_governance\Codec\HatId;
use Drupal\safe_governance\Codec\HatsCodec;
use Drupal\safe_governance\Entity\GovernanceProposalInterface;
use Drupal\safe_governance\Entity\SafeGovernanceInterface;
use Drupal\safe_governance\Snapshot\VotingStrategy;
use Drupal\safe_governance_group\Access\GovernanceAccess;
use Drupal\safe_smart_accounts\Abi\AbiDecoder;
use Drupal\safe_smart_accounts\Abi\AbiEncoder;
use Drupal\Tests\safe_governance_group\Kernel\GovernanceGroupKernelTestBase;
use Drupal\user\UserInterface;
use GuzzleHttp\Psr7\Response;
use Psr\Http\Message\RequestInterface;

/**
 * What the apps are told about votes, and what they are not.
 *
 * @group localnodes_app
 * @group localnodes_platform
 */
final class VotesTest extends GovernanceGroupKernelTestBase {

  private const HATS = '0x3bc1A0Ad72417f2d411118085256fC53CBdDd137';

  private const ANA = '0x9f082e184259d2f7089df5ced36679bb88bfe123';

  private const BEN = '0x00000000000000000000000000000000beef0002';

  private const STRANGER = '0x00000000000000000000000000000000beef0003';

  /**
   * Who has the voting role, by block ("latest" is now); NULL: no answer.
   *
   * @var array<string, string[]|null>
   */
  private array $voters = [];

  private UserInterface $ana;

  private UserInterface $ben;

  private UserInterface $noWallet;

  private UserInterface $outsider;

  private SafeGovernanceInterface $record;

  protected function setUp(): void {
    parent::setUp();
    // The module itself needs all of Open Social; its classes need only this.
    $module = dirname(__DIR__, 3);
    $loader = $this->container->get('class_loader');
    $loader->addPsr4('Drupal\\localnodes_app_votes\\', $module . '/src');
    $loader->addPsr4('Drupal\\localnodes_app\\', dirname($module, 2) . '/src');

    $this->ana = $this->createSiteUser('Ana', self::ANA);
    $this->ben = $this->createSiteUser('Ben', self::BEN);
    $this->noWallet = $this->createSiteUser('Nora');
    $this->outsider = $this->createSiteUser('Olu', self::STRANGER);
    $this->createVotingGroup(['members' => [[$this->ana, FALSE], [$this->ben, FALSE], [$this->noWallet, FALSE]]]);
    $this->network->set('contracts', ['hats' => self::HATS] + $this->network->getContracts())->save();
    // As on a community's public groups: anyone signed in may look.
    $this->createGroupRole([
      'id' => self::GROUP_TYPE . '-outsider',
      'group_type' => self::GROUP_TYPE,
      'scope' => PermissionScopeInterface::OUTSIDER_ID,
      'global_role' => 'authenticated',
      'permissions' => ['view group', 'view group votes'],
    ]);
    // Saving checks that whoever does it may see the group's fund.
    $this->setCurrentUser($this->ana);
    $record = $this->entityTypeManager->getStorage('safe_governance')->create([
      'safe_account' => $this->safe->id(),
      'network' => $this->safe->getNetwork(),
      'space' => 'garden-tools.eth',
      'quorum_votes' => 5,
      'voting_period' => 259200,
      'proposer_rule' => SafeGovernanceInterface::PROPOSER_HAT,
      'reality_timeout' => 3600,
      'status' => SafeGovernanceInterface::STATUS_READY,
      'module' => '0xD1d1d1D1d1d1D1d1D1D1D1d1d1D1D1D1d1D1d1d1',
      'arbitrator' => '0x2222222222222222222222222222222222222222',
      'top_hat' => HatId::toUint('5000'),
      'member_hat' => HatId::toUint('5000.1'),
      'proposer_hat' => HatId::toUint('5000.2'),
      'voting_strategy' => VotingStrategy::memberHat(self::HATS, '5000.1'),
    ]);
    $record->save();
    $this->record = $record;
    $this->voters = ['latest' => [self::ANA, self::BEN], '0x64' => [self::ANA, self::BEN]];
  }

  public function testTheListPutsOpenVotesFirstAndComesInParts(): void {
    $this->proposal(['title' => 'Old', 'scores' => ['3', '1', '1'], 'scores_total' => '5'] + $this->ended());
    $this->proposal(['title' => 'Later', 'voting_end' => $this->now + 7200]);
    $this->proposal(['title' => 'Sooner', 'voting_end' => $this->now + 3600]);
    $list = $this->votes()->ofGroup($this->group, $this->ana, NULL);
    $this->assertSame(['Sooner', 'Later', 'Old'], array_column($list['items'], 'title'));
    $this->assertSame(['open', 'open', 'passed'], array_column($list['items'], 'state'));
    $this->assertNull($list['next']);

    for ($i = 0; $i < 18; $i++) {
      $this->proposal();
    }
    $first = $this->votes()->ofGroup($this->group, $this->ana, NULL);
    $rest = $this->votes()->ofGroup($this->group, $this->ana, $first['next']);
    $this->assertSame([20, 1, NULL], [count($first['items']), count($rest['items']), $rest['next']]);
    $this->assertCount(21, array_unique(array_column([...$first['items'], ...$rest['items']], 'id')));
    $this->expectException(InvalidInput::class);
    $this->votes()->ofGroup($this->group, $this->ana, '1 OR 1');
  }

  public function testEachMomentOfAVote(): void {
    $results = ['scores' => ['2', '1', '0'], 'scores_total' => '3'];
    foreach ([
      'upcoming' => ['voting_start' => $this->now + 60],
      'open' => $results,
      'counting' => ['voting_end' => $this->now - 1] + $results,
      'not-passed' => $results + $this->ended(),
    ] as $state => $values) {
      $vote = $this->vote($this->proposal($values), $this->ana);
      $this->assertSame($state, $vote['state']);
      $this->assertSame($state === 'open' ? 'can' : 'closed', $vote['standing']);
      $this->assertSame($state === 'open', $vote['needsVote']);
      if ($state === 'counting') {
        $this->assertNull($vote['results']);
      }
      elseif ($state !== 'upcoming') {
        $this->assertEquals(['for' => 2, 'against' => 1, 'abstain' => 0, 'needed' => 5, 'asOf' => date('c', $this->now)], $vote['results']);
      }
    }
    $this->assertNull($this->vote($this->proposal(['read_at' => NULL]), $this->ana)['results']);
  }

  public function testWhyAPersonCannotVote(): void {
    $proposal = $this->proposal();
    $this->assertSame('can', $this->standing($proposal, $this->ana));
    $this->assertSame('no-wallet', $this->standing($proposal, $this->noWallet));
    $this->assertSame('members-only', $this->standing($proposal, $this->outsider));

    $this->voters = ['latest' => [self::BEN], '0x64' => []];
    $this->assertSame('not-approved', $this->standing($proposal, $this->ana));
    $this->assertSame('too-recent', $this->standing($proposal, $this->ben));
    $this->voters = ['latest' => NULL];
    $this->assertSame('unknown', $this->standing($proposal, $this->ben));
    $this->assertFalse($this->vote($proposal, $this->ben)['needsVote']);

    // Someone who voted can change it, whatever their role is now.
    $proposal->setVotes([self::BEN => ['choice' => 2, 'created' => $this->now, 'receipt' => '0x1', 'confirmed' => TRUE]])->save();
    $vote = $this->vote($proposal, $this->ben);
    $this->assertSame(['can', 'against', $this->now, FALSE], [$vote['standing'], $vote['yourVote'], $vote['yourVoteAt'], $vote['needsVote']]);
    $this->assertSame($this->now, $this->votes()->ofGroup($this->group, $this->ben, NULL)['items'][0]['yourVoteAt']);
    $other = $this->vote($proposal, $this->ana);
    $this->assertSame([NULL, NULL], [$other['yourVote'], $other['yourVoteAt']]);
  }

  public function testOnlySomeoneWhoCanVoteIsToldWhatASignedVoteNames(): void {
    $open = $this->proposal();
    $this->assertSame(['space' => 'garden-tools.eth', 'proposal' => $open->getHubId()], $this->vote($open, $this->ana)['signing']);
    foreach ([[$open, $this->noWallet], [$open, $this->outsider], [$this->proposal($this->ended()), $this->ana]] as [$proposal, $who]) {
      $vote = $this->vote($proposal, $who);
      $this->assertNull($vote['signing'], $vote['standing']);
      $this->assertStringNotContainsString($proposal->getHubId(), json_encode($vote));
    }
  }

  public function testAPaymentNamesPeopleToMembersOnly(): void {
    $payment = fn (string $to, array $values = []): GovernanceProposalInterface => $this->proposal($values + [
      'kind' => GovernanceProposalInterface::KIND_PAYMENT,
      'module_tx' => ['to' => $to, 'value' => '250000000000000000', 'data' => '0x', 'operation' => 0],
    ]);
    $toBen = $payment(self::BEN);
    $vote = $this->vote($toBen, $this->ana);
    $this->assertSame('payment', $vote['kind']);
    $this->assertSame(['0.25 ETH', 'Ben', self::BEN, TRUE, NULL], [$vote['payment']['amount'], $vote['payment']['to'], strtolower($vote['payment']['account']), $vote['payment']['practice'], $vote['payment']['progress']]);
    $this->assertSame(['id' => $this->ana->uuid(), 'name' => 'Ana'], $vote['author']);
    $this->assertStringContainsString('goes out automatically', $vote['note']);

    $seen = $this->vote($toBen, $this->outsider);
    $this->assertSame(['0.25 ETH', NULL, NULL, NULL], [$seen['payment']['amount'], $seen['payment']['to'], $seen['payment']['account'], $seen['author']]);
    $this->assertStringNotContainsStringIgnoringCase(substr(self::BEN, 2), json_encode($seen));

    $away = $this->vote($payment('0x00000000000000000000000000000000beef0009'), $this->ana)['payment'];
    $this->assertNull($away['to']);
    $this->assertSame('0x00000000000000000000000000000000beef0009', strtolower($away['account']));

    foreach (['waiting_final' => 'waiting', 'safety_check' => 'waiting', 'sending' => 'sending', 'carried_out' => 'paid', 'on_hold' => 'stopped', 'failed' => 'stopped'] as $execution => $progress) {
      $passed = $payment(self::BEN, ['scores' => ['5', '0', '0'], 'scores_total' => '5', 'execution_state' => $execution] + $this->ended());
      $this->assertSame($progress, $this->vote($passed, $this->ana)['payment']['progress'], $execution);
    }
    $this->assertNull($this->vote($this->proposal(), $this->ana)['payment']);
  }

  public function testOnlySomeoneWhoMaySeeVotesSeesThem(): void {
    $proposal = $this->proposal();
    [$groups, $found] = $this->votes()->find($proposal->uuid(), $this->ana);
    $this->assertSame([[(int) $this->group->id()], $proposal->id()], [array_map(static fn ($group): int => (int) $group->id(), $groups), $found->id()]);
    $this->assertNull($this->votes()->find('00000000-0000-4000-8000-000000000000', $this->ana));

    foreach ($this->entityTypeManager->getStorage('group_role')->loadMultiple() as $role) {
      $role->revokePermission('view group votes')->save();
    }
    $this->assertNull($this->votes()->vote($this->group, $proposal, $this->ana));
    $this->assertNull($this->votes()->ofGroup($this->group, $this->ana, NULL));
    $this->assertSame([], $this->votes()->open([$this->group], $this->ana));
  }

  public function testAGroupThatIsNotReadyHasNoVotes(): void {
    $proposal = $this->proposal();
    $this->record->set('status', SafeGovernanceInterface::STATUS_DRAFT)->save();
    $this->assertNull($this->votes()->ofGroup($this->group, $this->ana, NULL));
    $this->assertNull($this->votes()->find($proposal->uuid(), $this->ana));
  }

  public function testTheFirstScreenGetsOpenVotesOnly(): void {
    $this->proposal(['title' => 'Later', 'voting_end' => $this->now + 7200]);
    $this->proposal(['title' => 'Sooner', 'voting_end' => $this->now + 3600]);
    $this->proposal(['title' => 'Next week', 'voting_start' => $this->now + 60]);
    $this->proposal($this->ended());
    $this->assertSame(['Sooner', 'Later'], array_column($this->votes()->open([$this->group], $this->ana), 'title'));
  }

  public function testGroupsThatShareAFundShareItsVotes(): void {
    $other = $this->entityTypeManager->getStorage('group')->create(['type' => self::GROUP_TYPE, 'label' => 'Second', 'uid' => $this->outsider->id()]);
    $other->save();
    $this->container->get('group_treasury.treasury_service')->addTreasury($other, $this->safe);
    $proposal = $this->proposal();

    $other->addMember($this->outsider);
    $ids = fn (UserInterface $who): array => array_map(static fn ($group): int => (int) $group->id(), $this->votes()->find($proposal->uuid(), $who)[0]);
    $this->assertSame([(int) $this->group->id(), (int) $other->id()], $ids($this->ana));
    $this->assertSame([(int) $other->id(), (int) $this->group->id()], $ids($this->outsider));
    $this->assertCount(1, $this->votes()->open([$this->group, $other], $this->ana));

    // In both groups, but voting in one: that one answers.
    $this->entityTypeManager->getStorage('group_role')->load(self::GROUP_TYPE . '-member')->revokePermission(GovernanceAccess::VOTE)->save();
    $this->createGroupRole([
      'id' => self::GROUP_TYPE . '-voter',
      'group_type' => self::GROUP_TYPE,
      'scope' => PermissionScopeInterface::INDIVIDUAL_ID,
      'permissions' => ['view group', 'view group votes', GovernanceAccess::VOTE],
    ]);
    $other->addMember($this->ana, ['group_roles' => [self::GROUP_TYPE . '-voter']]);
    $this->assertSame([(int) $other->id(), (int) $this->group->id()], $ids($this->ana));
    $open = $this->votes()->open([$this->group, $other], $this->ana);
    $this->assertSame([[$other->uuid(), TRUE]], array_map(static fn (array $vote): array => [$vote['group']['id'], $vote['needsVote']], $open));
  }

  private function votes(): Votes {
    // Each call stands for a request of its own.
    return new Votes(
      $this->entityTypeManager,
      $this->container->get('group_permission.checker'),
      $this->container->get('safe_governance_group.membership_queue'),
      $this->container->get('safe_governance_group.votes_list'),
      $this->container->get('safe_governance.ui'),
      $this->container->get('safe_smart_accounts.user_signer_resolver'),
      $this->container->get('safe_smart_accounts.network_registry'),
      $this->container->get('datetime.time'),
    );
  }

  private function vote(GovernanceProposalInterface $proposal, UserInterface $who): array {
    return $this->votes()->vote($this->group, $proposal, $who);
  }

  private function standing(GovernanceProposalInterface $proposal, UserInterface $who): string {
    return $this->vote($proposal, $who)['standing'];
  }

  private function ended(): array {
    return ['voting_end' => $this->now - 3600, 'hub_state' => 'closed', 'scores_state' => 'final'];
  }

  private function proposal(array $values = []): GovernanceProposalInterface {
    static $n = 0;
    $n++;
    $proposal = $this->entityTypeManager->getStorage('governance_proposal')->create($values + [
      'governance' => $this->record->id(),
      'hub_id' => '0x' . str_pad(dechex(0x7000 + $n), 64, '0', STR_PAD_LEFT),
      'kind' => GovernanceProposalInterface::KIND_DECISION,
      'title' => "Vote $n",
      'body' => 'Why',
      'author' => self::ANA,
      'voting_start' => $this->now - 7200,
      'voting_end' => $this->now + 86400,
      'snapshot_block' => '100',
      'choices' => ['For', 'Against', 'Abstain'],
      'hub_state' => 'active',
      'scores_state' => 'pending',
      'scores' => ['0', '0', '0'],
      'scores_total' => '0',
      'quorum' => '5',
      'read_at' => $this->now,
    ]);
    $proposal->save();
    return $proposal;
  }

  /**
   * Answers who has the voting role from $voters.
   */
  public function chainAnswer(RequestInterface $request): Response {
    $body = json_decode((string) $request->getBody(), TRUE);
    $data = strtolower((string) ($body['params'][0]['data'] ?? ''));
    if (!str_starts_with($data, HatsCodec::IS_WEARER_OF_HAT)) {
      return parent::chainAnswer($request);
    }
    $voters = $this->voters[$body['params'][1] ?? 'latest'] ?? NULL;
    if ($voters === NULL) {
      return new Response(503, [], 'down');
    }
    $words = AbiDecoder::words('0x' . substr($data, 10));
    return new Response(200, ['Content-Type' => 'application/json'], (string) json_encode([
      'jsonrpc' => '2.0',
      'id' => $body['id'] ?? 1,
      'result' => AbiEncoder::encode(['bool'], [in_array(strtolower(AbiDecoder::address($words[0])), $voters, TRUE)]),
    ]));
  }

}
