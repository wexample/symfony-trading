<?php

namespace Wexample\SymfonyTrading\Tests\Integration;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Uid\Uuid;
use Wexample\SymfonyTrading\Entity\OrderIntent;
use Wexample\SymfonyTrading\Enum\EngineHold;
use Wexample\SymfonyTrading\Enum\OrderIntentAction;
use Wexample\SymfonyTrading\Enum\OrderIntentStatus;
use Wexample\SymfonyTrading\Enum\OrderJournalStatus;
use Wexample\SymfonyTrading\Enum\OrderPurpose;
use Wexample\SymfonyTrading\Repository\FillRepository;
use Wexample\SymfonyTrading\Repository\OrderIntentRepository;
use Wexample\SymfonyTrading\Repository\OrderRepository;

/**
 * An application writes intents and reads the rest: the orders and the fills
 * are written here as an account's engine — another process — writes them,
 * straight in their tables, then read back through the entities.
 */
class OrderJournalTest extends KernelTestCase
{
    private EntityManagerInterface $entityManager;
    private OrderIntentRepository $intents;
    private OrderRepository $orders;
    private FillRepository $fills;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->entityManager = self::getContainer()->get(EntityManagerInterface::class);
        (new SchemaTool($this->entityManager))->createSchema($this->entityManager->getMetadataFactory()->getAllMetadata());
        $this->intents = self::getContainer()->get('test.order_intents');
        $this->orders = self::getContainer()->get('test.orders');
        $this->fills = self::getContainer()->get('test.fills');
    }

    public function testAnIntentIsWrittenPendingWithWhatItsActionNeeds(): void
    {
        $this->entityManager->persist(OrderIntent::open('account-1', 'lot-1', 'manager'));
        $this->entityManager->persist(OrderIntent::rest('account-1', 'lot-1', '95.5', null, 'runner'));
        $this->entityManager->flush();
        $this->entityManager->clear();

        [$rest, $open] = $this->intents->findOfSubject('lot-1');

        $this->assertSame(OrderIntentAction::OPEN, $open->getAction());
        $this->assertSame(OrderIntentStatus::PENDING, $open->getStatus());
        $this->assertSame('manager', $open->getSource());
        $this->assertSame([], $open->getParameters());
        $this->assertNull($open->getDateClosed());
        $this->assertSame(OrderIntentAction::REST, $rest->getAction());
        $this->assertSame(['stop' => '95.5', 'target' => null], $rest->getParameters());
        $this->assertEqualsWithDelta(time(), $rest->getDateCreated()->getTimestamp(), 5);
    }

    public function testADeciderSeesWhatItAlreadyAskedAndWasNotAnswered(): void
    {
        $this->entityManager->persist(OrderIntent::close('account-1', 'lot-1'));
        $this->entityManager->flush();

        $this->assertTrue($this->intents->hasPending('lot-1', OrderIntentAction::CLOSE));
        $this->assertFalse($this->intents->hasPending('lot-1', OrderIntentAction::OPEN));
        $this->assertFalse($this->intents->hasPending('lot-2', OrderIntentAction::CLOSE));

        // Ended by the engine: no longer waiting.
        $this->entityManager->getConnection()->executeStatement("UPDATE trading_order_intent SET status = 'done'");

        $this->assertFalse($this->intents->hasPending('lot-1', OrderIntentAction::CLOSE));
    }

    public function testWhatTheEngineWroteIsReadBack(): void
    {
        $intent = OrderIntent::open('account-1', 'lot-1');
        $this->entityManager->persist($intent);
        $this->entityManager->flush();
        $connection = $this->entityManager->getConnection();
        $orderId = Uuid::v7();
        $connection->insert('trading_order', [
            'id' => $orderId->toBinary(),
            'account' => 'account-1',
            'intent_id' => $intent->getId()->toBinary(),
            'subject' => 'lot-1',
            'purpose' => 'entry',
            'symbol' => 'BTC',
            'side' => 'buy',
            'type' => 'market',
            'quantity' => '0.5',
            'reduce_only' => 0,
            'client_order_id' => $orderId->toHex(),
            'external_id' => '4242',
            'status' => 'filled',
            'filled_quantity' => '0.5',
            'average_price' => '100.25',
            'fees' => '0.02',
            'date_created' => '2026-12-21 10:00:00',
            'date_closed' => '2026-12-21 10:00:01',
        ]);
        $connection->insert('trading_fill', [
            'id' => Uuid::v7()->toBinary(),
            'account' => 'account-1',
            'order_id' => $orderId->toBinary(),
            'external_id' => 'tid-1',
            'external_order_id' => '4242',
            'symbol' => 'BTC',
            'side' => 'buy',
            'quantity' => '0.5',
            'price' => '100.25',
            'fee' => '0.02',
            'fee_currency_code' => 'USDC',
            'date_executed' => '2026-12-21 10:00:01',
            'booked' => 1,
        ]);
        // One by hand at the broker: no order of the journal.
        $connection->insert('trading_fill', [
            'id' => Uuid::v7()->toBinary(),
            'account' => 'account-1',
            'external_id' => 'tid-2',
            'symbol' => 'ETH',
            'side' => 'sell',
            'quantity' => '1',
            'price' => '10',
            'fee' => '0',
            'fee_currency_code' => 'USDC',
            'date_executed' => '2026-12-21 11:00:00',
            'booked' => 0,
        ]);
        $this->entityManager->clear();

        [$order] = $this->orders->findOfSubject('lot-1');

        $this->assertSame(OrderPurpose::ENTRY, $order->getPurpose());
        $this->assertSame(OrderJournalStatus::FILLED, $order->getStatus());
        $this->assertFalse($order->getStatus()->isLive());
        $this->assertSame('lot-1', $order->getIntent()->getSubject());
        $this->assertSame($orderId->toHex(), $order->getClientOrderId());
        $this->assertSame('4242', $order->getExternalId());
        $this->assertEqualsWithDelta(0.5, (float) $order->getFilledQuantity(), 1e-12);
        $this->assertEqualsWithDelta(100.25, (float) $order->getAveragePrice(), 1e-12);
        $this->assertFalse($order->isReduceOnly());
        $this->assertNull($order->getTriggerPrice());

        [$fill] = $this->fills->findOfOrder($order);

        $this->assertSame('tid-1', $fill->getExternalId());
        $this->assertSame('USDC', $fill->getFeeCurrencyCode());
        $this->assertTrue($fill->isBooked());
        $this->assertNull($this->fills->findOneBy(['externalId' => 'tid-2'])->getOrder());
    }

    public function testAnAccountIsNotHeldUntilItIsSetSo(): void
    {
        $accounts = self::getContainer()->get('test.engine_accounts');

        $this->assertSame(EngineHold::NONE, $accounts->holdOf('account-1'));
        $this->assertFalse($accounts->isHeld('account-1'));

        $accounts->hold('account-1', EngineHold::OBSERVING);
        $this->entityManager->flush();

        $this->assertSame(EngineHold::OBSERVING, $accounts->holdOf('account-1'));
        $this->assertFalse($accounts->isHeld('account-1'));

        $accounts->hold('account-1', EngineHold::HOLDING);
        $this->entityManager->flush();
        $this->entityManager->clear();

        $this->assertTrue($accounts->isHeld('account-1'));
        $this->assertFalse($accounts->isHeld('account-2'));
        $this->assertCount(1, $accounts->findAll());
    }
}
