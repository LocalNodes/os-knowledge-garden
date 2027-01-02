<?php

declare(strict_types=1);

namespace Drupal\Tests\localnodes_app_voting\Kernel;

use Drupal\group_treasury\Service\PublicNotice;
use Drupal\localnodes_app_votes\Votes;
use Drupal\localnodes_app_voting\Ballot;
use Drupal\localnodes_app_voting\Refused;
use Drupal\safe_governance\Codec\HatId;
use Drupal\safe_governance\Entity\GovernanceProposalInterface;
use Drupal\safe_governance\Entity\SafeGovernanceInterface;
use Drupal\safe_governance\Snapshot\VotingStrategy;
use Drupal\safe_governance_hub_fixture\FixtureHubClient;
use Drupal\safe_smart_accounts\Value\Address;
use Drupal\Tests\safe_governance_group\Kernel\GovernanceGroupKernelTestBase;
use Drupal\user\UserInterface;
use Symfony\Component\HttpFoundation\Request;

/**
 * The phone app votes only with the member's own signature.
 *
 * @group localnodes_app
 * @group localnodes_platform
 */
final class BallotTest extends GovernanceGroupKernelTestBase {

  private const ANA = '0x9f082e184259d2f7089df5ced36679bb88bfe123';

  private const BEN = '0x15d34aaf54267db7d7c367839aaf71a00a2c6a65';

  private const STRANGER = '0x9965507d1a55bcc2695c58ba16fb37d819b0a4dc';

  private UserInterface $ana;

  private UserInterface $ben;

  private UserInterface $noWallet;

  private UserInterface $stranger;

  private GovernanceProposalInterface $proposal;

  protected function setUp(): void {
    parent::setUp();
    // The module itself needs all of Open Social; these classes do not.
    $module = dirname(__DIR__, 3);
    $loader = $this->container->get('class_loader');
    $loader->addPsr4('Drupal\\localnodes_app_voting\\', $module . '/src');
    $loader->addPsr4('Drupal\\localnodes_app_votes\\', dirname($module) . '/localnodes_app_votes/src');

    $this->ana = $this->createSiteUser('Ana', self::ANA);
    $this->ben = $this->createSiteUser('Ben', self::BEN);
    $this->noWallet = $this->createSiteUser('Nora');
    $this->stranger = $this->createSiteUser('Olu', self::STRANGER);
    $this->createVotingGroup(['members' => [[$this->ana, TRUE], [$this->ben, FALSE], [$this->noWallet, FALSE]]]);
    $this->setCurrentUser($this->ben);
    $record = $this->entityTypeManager->getStorage('safe_governance')->create([
      'safe_account' => $this->safe->id(),
      'network' => $this->safe->getNetwork(),
      'space' => 'garden-tools.eth',
      'quorum_votes' => 5,
      'voting_period' => 259200,
      'proposer_rule' => SafeGovernanceInterface::PROPOSER_ANY_MEMBER,
      'reality_timeout' => 3600,
      'status' => SafeGovernanceInterface::STATUS_READY,
      'module' => '0xD1d1d1D1d1d1D1d1D1D1D1d1d1D1D1D1d1D1d1d1',
      'arbitrator' => '0x2222222222222222222222222222222222222222',
      'top_hat' => HatId::toUint('5000'),
      'member_hat' => HatId::toUint('5000.1'),
      'proposer_hat' => HatId::toUint('5000.2'),
      'voting_strategy' => VotingStrategy::memberHat('0x3bc1A0Ad72417f2d411118085256fC53CBdDd137', '5000.1'),
    ]);
    $record->save();
    $this->proposal = $this->entityTypeManager->getStorage('governance_proposal')->create([
      'governance' => $record->id(),
      'hub_id' => '0x' . str_repeat('51', 32),
      'kind' => GovernanceProposalInterface::KIND_DECISION,
      'title' => 'Open on Sundays',
      'body' => 'Why',
      'author' => self::ANA,
      'voting_start' => $this->now - 3600,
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
    $this->proposal->save();
    $this->container->get('state')->set(FixtureHubClient::SCENARIO_KEY, 'vote_recorded');
  }

  public function testAMemberSignsWhatTheSiteGaveAndItIsPassedOn(): void {
    foreach (['for' => 1, 'against' => 2, 'abstain' => 3] as $choice => $number) {
      $given = $this->ballot()->give([$this->group], $this->proposal, $choice);
      $this->assertSame([$this->group->uuid(), 'Open on Sundays', $choice, Address::checksum(self::BEN), 11155111], [$given['group']['id'], $given['title'], $given['choice'], $given['address'], $given['chainId']]);
      $this->assertSame([$number, $given['address']], [$given['typedData']['message']['choice'], $given['typedData']['message']['from']]);
    }
    $this->assertSame([], $this->hub()->calls(), 'Giving a vote to sign casts nothing.');
    // The app checks the vote to sign against these, from GET /votes/{uuid}.
    $message = $given['typedData']['message'];
    $votes = new Votes(
      $this->entityTypeManager,
      $this->container->get('group_permission.checker'),
      $this->container->get('safe_governance_group.membership_queue'),
      $this->container->get('safe_governance_group.votes_list'),
      $this->container->get('safe_governance.ui'),
      $this->container->get('safe_smart_accounts.user_signer_resolver'),
      $this->container->get('safe_smart_accounts.network_registry'),
      $this->container->get('datetime.time'),
    );
    // Someone who voted may vote again, whatever the chain says of their role.
    $this->proposal->setVotes([self::BEN => ['choice' => 1, 'created' => $this->now, 'receipt' => '0x1', 'confirmed' => TRUE]])->save();
    $this->assertSame(['space' => $message['space'], 'proposal' => $message['proposal']], $votes->vote($this->group, $this->proposal, $this->ben)['signing']);

    $signed = $this->signed($given['typedData']);
    $taken = $this->ballot()->take([$this->group], $this->proposal, $signed);
    $this->assertSame(['abstain', $this->group->id()], [$taken['choice'], $taken['group']->id()]);
    $this->assertSame([json_decode($signed->getContent(), TRUE)], $this->hub()->posts());
    $this->assertSame([3, $message['timestamp']], [$this->proposal->getVotes()[self::BEN]['choice'], $this->proposal->getVotes()[self::BEN]['created']]);
    $vote = $votes->vote($this->group, $this->proposal, $this->ben);
    $this->assertSame(['abstain', $message['timestamp']], [$vote['yourVote'], $vote['yourVoteAt']]);
  }

  public function testOnlyTheMembersOwnUnchangedVoteIsTaken(): void {
    $typed = $this->ballot()->give([$this->group], $this->proposal, 'for')['typedData'];
    $this->assertRefused('refused', fn () => $this->ballot()->take([$this->group], $this->proposal, new Request()));
    $this->assertRefused('refused', fn () => $this->ballot()->take([$this->group], $this->proposal, $this->signed(array_replace_recursive($typed, ['message' => ['space' => 'other.eth']]))));
    $this->assertRefused('refused', fn () => $this->ballot()->take([$this->group], $this->proposal, $this->signed($typed, 'not a signature')));
    $this->setCurrentUser($this->ana);
    $this->assertRefused('wrong-account', fn () => $this->ballot()->take([$this->group], $this->proposal, $this->signed($typed)));
    $this->assertSame([], $this->hub()->calls());
    $this->assertSame([], $this->proposal->getVotes());
  }

  public function testNothingIsGivenOrTakenBeforeTheNoticeIsRead(): void {
    $typed = $this->ballot()->give([$this->group], $this->proposal, 'for')['typedData'];
    $this->config(PublicNotice::CONFIG)->set('text', 'Votes are public.')->save();
    $this->assertRefused('public-notice', fn () => $this->ballot()->give([$this->group], $this->proposal, 'for'));
    $this->assertRefused('public-notice', fn () => $this->ballot()->take([$this->group], $this->proposal, $this->signed($typed)));
    $this->assertSame([], $this->hub()->calls());

    $notice = $this->container->get('group_treasury.public_notice');
    $notice->acknowledge($this->ben, $this->group, $notice->currentHash());
    $this->assertSame('for', $this->ballot()->take([$this->group], $this->proposal, $this->signed($typed))['choice']);
  }

  public function testWhoMayNotVote(): void {
    $give = fn () => $this->ballot()->give([$this->group], $this->proposal, 'for');
    $this->setCurrentUser($this->noWallet);
    $this->assertRefused('no-wallet', $give);

    $this->setCurrentUser($this->stranger);
    $this->assertNull($give(), 'Not theirs to know about.');
    $this->assertNull($this->ballot()->take([$this->group], $this->proposal, new Request()));
    $this->assertNull($this->ballot()->give([], $this->proposal, 'for'));

    $this->setCurrentUser($this->ben);
    $this->entityTypeManager->getStorage('group_role')->load(self::GROUP_TYPE . '-member')->revokePermission('vote')->save();
    $this->assertRefused('members-only', $give);
    $this->assertRefused('members-only', fn () => $this->ballot()->take([$this->group], $this->proposal, new Request()));
  }

  public function testAClosedVoteAndTheVotingServicesRefusals(): void {
    $typed = $this->ballot()->give([$this->group], $this->proposal, 'for')['typedData'];
    $take = fn () => $this->ballot()->take([$this->group], $this->proposal, $this->signed($typed));
    $this->container->get('state')->set(FixtureHubClient::SCENARIO_KEY, 'no_such_scenario');
    $this->assertRefused('unavailable', $take, 502);
    $this->assertSame([], $this->proposal->getVotes());

    $this->proposal->set('voting_end', $this->now - 1)->save();
    $this->assertRefused('closed', $take);
    $this->assertRefused('closed', fn () => $this->ballot()->give([$this->group], $this->proposal, 'for'));
  }

  public function testOnePersonCannotKeepAsking(): void {
    for ($i = 0; $i < 60; $i++) {
      $this->ballot()->give([$this->group], $this->proposal, 'for');
    }
    $this->assertRefused('busy', fn () => $this->ballot()->give([$this->group], $this->proposal, 'for'), 429);
    $this->assertRefused('busy', fn () => $this->ballot()->take([$this->group], $this->proposal, new Request()), 429);
    $this->setCurrentUser($this->ana);
    $this->assertNotNull($this->ballot()->give([$this->group], $this->proposal, 'for'));
  }

  private function assertRefused(string $reason, callable $asked, int $status = 409): void {
    try {
      $asked();
    }
    catch (Refused $refused) {
      $this->assertSame([$reason, $status], [$refused->reason, $refused->status]);
      return;
    }
    $this->fail("Not refused: $reason");
  }

  private function signed(array $typed, string $signature = ''): Request {
    return new Request(content: json_encode([
      'address' => $typed['message']['from'],
      'sig' => $signature ?: '0x' . str_repeat('cd', 65),
      'data' => ['domain' => $typed['domain'], 'types' => ['Vote' => $typed['types']['Vote']], 'message' => $typed['message']],
    ]));
  }

  private function ballot(): Ballot {
    return Ballot::create($this->container);
  }

  private function hub(): FixtureHubClient {
    return $this->container->get('safe_governance.hub_client');
  }

}
