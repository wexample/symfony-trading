<?php

namespace Wexample\SymfonyTrading\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Wexample\Pseudocode\Attribute\PseudocodeExport;
use Wexample\SymfonyHelpers\Entity\AbstractEntity;
use Wexample\SymfonyTrading\Enum\OrderIntentAction;
use Wexample\SymfonyTrading\Enum\OrderIntentStatus;
use Wexample\SymfonyTrading\Repository\OrderIntentRepository;

/**
 * What is asked of an account's engine about one lot: open it, close it, rest
 * the prices it is to close at at the broker. Whoever decides — a page, a
 * strategy — writes one and nothing else: it never touches the lot, an order
 * or the broker. The account's engine, the only one acting on that account,
 * reads the intents waiting and says how each ended.
 *
 * An intent is inserted, never changed by who wrote it: two deciders asking at
 * the same moment write two rows, and neither undoes what the engine wrote in
 * between.
 *
 * `account` and `subject` are the application's own names — the account an
 * engine runs for, the lot it keeps —: this package knows neither.
 *
 * Exported with its table and columns (assets/data/entity/order_intent.json):
 * wexample-trading reads and writes it through the entity it generates from
 * it.
 */
#[ORM\Entity(repositoryClass: OrderIntentRepository::class)]
#[ORM\Table(name: 'trading_order_intent')]
#[ORM\Index(name: 'trading_order_intent_idx_account_status', columns: ['account', 'status'])]
#[ORM\Index(name: 'trading_order_intent_idx_subject', columns: ['subject'])]
#[PseudocodeExport(inherited: true)]
class OrderIntent extends AbstractEntity
{
    /** `rest`: the stop asked, decimal text; none or absent, no stop. */
    public const string PARAMETER_STOP = 'stop';

    /** `rest`: the target asked, decimal text; none or absent, no target. */
    public const string PARAMETER_TARGET = 'target';

    /** The account it is asked on, as the application names its engines' accounts. */
    #[ORM\Column(type: Types::STRING, length: 64)]
    protected string $account;

    /** The lot it is about, as the application names it. */
    #[ORM\Column(type: Types::STRING, length: 64)]
    protected string $subject;

    /** open, close or rest (OrderIntentAction). */
    #[ORM\Column(type: Types::STRING, length: 16)]
    protected string $action;

    /**
     * What the action needs beyond the lot itself.
     *
     * @var array<string, scalar|null>
     */
    #[ORM\Column(type: Types::JSON)]
    protected array $parameters = [];

    /** Who asked, as the application names its deciders; none said, none. */
    #[ORM\Column(type: Types::STRING, length: 32, nullable: true)]
    protected ?string $source = null;

    /** pending, done, refused or superseded (OrderIntentStatus): written `pending`, the rest is the engine's. */
    #[ORM\Column(type: Types::STRING, length: 16)]
    protected string $status = OrderIntentStatus::PENDING->value;

    /** Why it was refused, or what it was superseded by. */
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $reason = null;

    /** UTC. */
    #[ORM\Column(name: 'date_created', type: Types::DATETIME_IMMUTABLE)]
    protected \DateTimeImmutable $dateCreated;

    /** When the engine said how it ended, UTC. */
    #[ORM\Column(name: 'date_closed', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    protected ?\DateTimeImmutable $dateClosed = null;

    /**
     * @param array<string, scalar|null> $parameters
     */
    public function __construct(
        string $account,
        string $subject,
        OrderIntentAction $action,
        array $parameters = [],
        ?string $source = null,
    ) {
        parent::__construct();
        $this->account = $account;
        $this->subject = $subject;
        $this->action = $action->value;
        $this->parameters = $parameters;
        $this->source = $source;
        $this->dateCreated = new \DateTimeImmutable('now', new \DateTimeZone('UTC'));
    }

    /** The lot opened, at the market. */
    public static function open(string $account, string $subject, ?string $source = null): self
    {
        return new self($account, $subject, OrderIntentAction::OPEN, [], $source);
    }

    /** The lot closed, at the market. */
    public static function close(string $account, string $subject, ?string $source = null): self
    {
        return new self($account, $subject, OrderIntentAction::CLOSE, [], $source);
    }

    /**
     * The prices the lot is to close at at the broker, both said each time:
     * one left null rests no more.
     */
    public static function rest(string $account, string $subject, ?string $stop, ?string $target, ?string $source = null): self
    {
        return new self($account, $subject, OrderIntentAction::REST, [self::PARAMETER_STOP => $stop, self::PARAMETER_TARGET => $target], $source);
    }

    public function getAccount(): string
    {
        return $this->account;
    }

    public function getSubject(): string
    {
        return $this->subject;
    }

    public function getAction(): OrderIntentAction
    {
        return OrderIntentAction::from($this->action);
    }

    /**
     * @return array<string, scalar|null>
     */
    public function getParameters(): array
    {
        return $this->parameters;
    }

    public function getSource(): ?string
    {
        return $this->source;
    }

    public function getStatus(): OrderIntentStatus
    {
        return OrderIntentStatus::from($this->status);
    }

    public function getReason(): ?string
    {
        return $this->reason;
    }

    public function getDateCreated(): \DateTimeImmutable
    {
        return $this->dateCreated;
    }

    public function getDateClosed(): ?\DateTimeImmutable
    {
        return $this->dateClosed;
    }
}
