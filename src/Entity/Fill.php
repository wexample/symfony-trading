<?php

namespace Wexample\SymfonyTrading\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Wexample\Pseudocode\Attribute\PseudocodeExport;
use Wexample\SymfonyHelpers\Entity\AbstractEntity;
use Wexample\SymfonyTrading\Repository\FillRepository;

/**
 * One execution on an account, as its broker reported it
 * (symfony-remote-market-broker's `AccountFill`), kept by the account's
 * engine: every one of them, whoever placed its order. One of an order of the
 * journal says which (`order`); one without is the account's owner's, by hand
 * at the broker — what the account holds beyond what the engine sent —, or the
 * broker's own, closing what was held as it settled the market (`settlement`).
 *
 * `externalId` is the broker's own: a fill read twice is written once.
 *
 * Exported with its table and columns (assets/data/entity/fill.json):
 * wexample-trading writes it through the entity it generates from it.
 */
#[ORM\Entity(repositoryClass: FillRepository::class)]
#[ORM\Table(name: 'trading_fill')]
#[ORM\UniqueConstraint(name: 'trading_fill_uniq_account_external_id', columns: ['account', 'external_id'])]
#[ORM\Index(name: 'trading_fill_idx_account_date', columns: ['account', 'date_executed'])]
#[PseudocodeExport(inherited: true)]
class Fill extends AbstractEntity
{
    /** The account it was executed on, as the application names its engines' accounts. */
    #[ORM\Column(type: Types::STRING, length: 64)]
    protected string $account;

    /** The order of the journal it filled; none, an order placed by hand at the broker. */
    #[ORM\ManyToOne(targetEntity: Order::class)]
    #[ORM\JoinColumn(name: 'order_id', nullable: true, onDelete: 'SET NULL')]
    protected ?Order $order = null;

    /** The broker's own id of the fill. */
    #[ORM\Column(name: 'external_id', type: Types::STRING, length: 128)]
    protected string $externalId;

    /** The broker's id of the order it filled. */
    #[ORM\Column(name: 'external_order_id', type: Types::STRING, length: 64, nullable: true)]
    protected ?string $externalOrderId = null;

    /** The broker's own name of its market. */
    #[ORM\Column(type: Types::STRING, length: 64)]
    protected string $symbol;

    /** buy or sell (symfony-remote-market-broker's FillSide). */
    #[ORM\Column(type: Types::STRING, length: 8)]
    protected string $side;

    #[ORM\Column(type: Types::DECIMAL, precision: 36, scale: 18)]
    protected string $quantity;

    #[ORM\Column(type: Types::DECIMAL, precision: 36, scale: 18)]
    protected string $price;

    /** What the broker kept, in `feeCurrencyCode`; negative, a rebate. */
    #[ORM\Column(type: Types::DECIMAL, precision: 36, scale: 18)]
    protected string $fee;

    #[ORM\Column(name: 'fee_currency_code', type: Types::STRING, length: 16)]
    protected string $feeCurrencyCode;

    /** What it closed of a position gained or lost, when the broker says it. */
    #[ORM\Column(name: 'realized_pnl', type: Types::DECIMAL, precision: 36, scale: 18, nullable: true)]
    protected ?string $realizedPnl = null;

    /** UTC. */
    #[ORM\Column(name: 'date_executed', type: Types::DATETIME_IMMUTABLE)]
    protected \DateTimeImmutable $dateExecuted;

    /**
     * Whether the engine has counted it in its books — its order's fees, or,
     * for one placed by hand, what the account holds beyond the lots —: what
     * keeps a fill read twice from being counted twice.
     */
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $booked = false;

    /**
     * Whether the broker closed the position itself, settling the whole market
     * — a share that splits, a contract that ends —: no order asked for it, and
     * every lot held there is closed by it.
     */
    #[ORM\Column(type: Types::BOOLEAN, options: ['default' => false])]
    protected bool $settlement = false;

    public function getAccount(): string
    {
        return $this->account;
    }

    public function getOrder(): ?Order
    {
        return $this->order;
    }

    public function getExternalId(): string
    {
        return $this->externalId;
    }

    public function getExternalOrderId(): ?string
    {
        return $this->externalOrderId;
    }

    public function getSymbol(): string
    {
        return $this->symbol;
    }

    public function getSide(): string
    {
        return $this->side;
    }

    public function getQuantity(): string
    {
        return $this->quantity;
    }

    public function getPrice(): string
    {
        return $this->price;
    }

    public function getFee(): string
    {
        return $this->fee;
    }

    public function getFeeCurrencyCode(): string
    {
        return $this->feeCurrencyCode;
    }

    public function getRealizedPnl(): ?string
    {
        return $this->realizedPnl;
    }

    public function getDateExecuted(): \DateTimeImmutable
    {
        return $this->dateExecuted;
    }

    public function isBooked(): bool
    {
        return $this->booked;
    }

    public function isSettlement(): bool
    {
        return $this->settlement;
    }
}
