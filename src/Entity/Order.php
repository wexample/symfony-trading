<?php

namespace Wexample\SymfonyTrading\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Wexample\Pseudocode\Attribute\PseudocodeExport;
use Wexample\SymfonyHelpers\Entity\AbstractEntity;
use Wexample\SymfonyTrading\Enum\OrderJournalStatus;
use Wexample\SymfonyTrading\Enum\OrderPurpose;
use Wexample\SymfonyTrading\Repository\OrderRepository;

/**
 * An order an account's engine sent to its broker: the journal. Written before
 * it is sent, under a name of its own (`clientOrderId`) the broker keeps it
 * by — so that whatever became of the answer, a restart included, the order
 * is read back there rather than sent again.
 *
 * Written by the engine alone, read here: an application shows what was sent
 * for a lot (`subject`), by which intent, and how the broker ended it.
 *
 * A resting order moved is another order, replacing the one named by
 * `replacedClientOrderId`.
 *
 * Exported with its table and columns (assets/data/entity/order.json):
 * wexample-trading writes it through the entity it generates from it.
 */
#[ORM\Entity(repositoryClass: OrderRepository::class)]
#[ORM\Table(name: 'trading_order')]
#[ORM\UniqueConstraint(name: 'trading_order_uniq_client_order_id', columns: ['client_order_id'])]
#[ORM\Index(name: 'trading_order_idx_account_status', columns: ['account', 'status'])]
#[ORM\Index(name: 'trading_order_idx_subject', columns: ['subject'])]
#[PseudocodeExport(inherited: true)]
class Order extends AbstractEntity
{
    /** The account it was sent on, as the application names its engines' accounts. */
    #[ORM\Column(type: Types::STRING, length: 64)]
    protected string $account;

    /** The intent it was sent for; none on one taken back from before the journal. */
    #[ORM\ManyToOne(targetEntity: OrderIntent::class)]
    #[ORM\JoinColumn(name: 'intent_id', nullable: true, onDelete: 'SET NULL')]
    protected ?OrderIntent $intent = null;

    /** The lot it trades for, as the application names it. */
    #[ORM\Column(type: Types::STRING, length: 64, nullable: true)]
    protected ?string $subject = null;

    /** entry, exit, stop or target (OrderPurpose). */
    #[ORM\Column(type: Types::STRING, length: 16)]
    protected string $purpose;

    /** The broker's own name of its market. */
    #[ORM\Column(type: Types::STRING, length: 64)]
    protected string $symbol;

    /** buy or sell (symfony-remote-market-broker's FillSide). */
    #[ORM\Column(type: Types::STRING, length: 8)]
    protected string $side;

    /** market, stop_market or take_profit_market (symfony-remote-market-broker's OrderType). */
    #[ORM\Column(type: Types::STRING, length: 24)]
    protected string $type;

    #[ORM\Column(type: Types::DECIMAL, precision: 36, scale: 18)]
    protected string $quantity;

    /** The price it waits for; none at the market. */
    #[ORM\Column(name: 'trigger_price', type: Types::DECIMAL, precision: 36, scale: 18, nullable: true)]
    protected ?string $triggerPrice = null;

    /** Never opening or growing a position. */
    #[ORM\Column(name: 'reduce_only', type: Types::BOOLEAN)]
    protected bool $reduceOnly = false;

    /** long or short, on an account holding both side by side; none on one holding their sum. */
    #[ORM\Column(name: 'position_side', type: Types::STRING, length: 8, nullable: true)]
    protected ?string $positionSide = null;

    /** The name the engine gave it, which the broker keeps it by. */
    #[ORM\Column(name: 'client_order_id', type: Types::STRING, length: 64)]
    protected string $clientOrderId;

    /** The broker's own id, once it answered. */
    #[ORM\Column(name: 'external_id', type: Types::STRING, length: 64, nullable: true)]
    protected ?string $externalId = null;

    /** The order it took the place of at the broker, by the name the engine gave that one. */
    #[ORM\Column(name: 'replaced_client_order_id', type: Types::STRING, length: 64, nullable: true)]
    protected ?string $replacedClientOrderId = null;

    /** sent, open, filled, cancelled, refused or lost (OrderJournalStatus). */
    #[ORM\Column(type: Types::STRING, length: 16)]
    protected string $status;

    #[ORM\Column(name: 'filled_quantity', type: Types::DECIMAL, precision: 36, scale: 18)]
    protected string $filledQuantity = '0';

    #[ORM\Column(name: 'average_price', type: Types::DECIMAL, precision: 36, scale: 18, nullable: true)]
    protected ?string $averagePrice = null;

    /** What its fills paid, in the account's currency. */
    #[ORM\Column(type: Types::DECIMAL, precision: 36, scale: 18)]
    protected string $fees = '0';

    /** Why it was refused, taken off or lost, in the broker's words where it said. */
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $reason = null;

    /** When it was written, just before it was sent, UTC. */
    #[ORM\Column(name: 'date_created', type: Types::DATETIME_IMMUTABLE)]
    protected \DateTimeImmutable $dateCreated;

    /** Until when what sent it could still reach the broker, UTC: past it, an order the broker does not know is lost. */
    #[ORM\Column(name: 'date_expires', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    protected ?\DateTimeImmutable $dateExpires = null;

    /** When it ended, UTC. */
    #[ORM\Column(name: 'date_closed', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    protected ?\DateTimeImmutable $dateClosed = null;

    public function getAccount(): string
    {
        return $this->account;
    }

    public function getIntent(): ?OrderIntent
    {
        return $this->intent;
    }

    public function getSubject(): ?string
    {
        return $this->subject;
    }

    public function getPurpose(): OrderPurpose
    {
        return OrderPurpose::from($this->purpose);
    }

    public function getSymbol(): string
    {
        return $this->symbol;
    }

    public function getSide(): string
    {
        return $this->side;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getQuantity(): string
    {
        return $this->quantity;
    }

    public function getTriggerPrice(): ?string
    {
        return $this->triggerPrice;
    }

    public function isReduceOnly(): bool
    {
        return $this->reduceOnly;
    }

    public function getPositionSide(): ?string
    {
        return $this->positionSide;
    }

    public function getClientOrderId(): string
    {
        return $this->clientOrderId;
    }

    public function getExternalId(): ?string
    {
        return $this->externalId;
    }

    public function getReplacedClientOrderId(): ?string
    {
        return $this->replacedClientOrderId;
    }

    public function getStatus(): OrderJournalStatus
    {
        return OrderJournalStatus::from($this->status);
    }

    public function getFilledQuantity(): string
    {
        return $this->filledQuantity;
    }

    public function getAveragePrice(): ?string
    {
        return $this->averagePrice;
    }

    public function getFees(): string
    {
        return $this->fees;
    }

    public function getReason(): ?string
    {
        return $this->reason;
    }

    public function getDateCreated(): \DateTimeImmutable
    {
        return $this->dateCreated;
    }

    public function getDateExpires(): ?\DateTimeImmutable
    {
        return $this->dateExpires;
    }

    public function getDateClosed(): ?\DateTimeImmutable
    {
        return $this->dateClosed;
    }
}
