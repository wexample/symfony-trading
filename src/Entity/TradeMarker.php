<?php

namespace Wexample\SymfonyTrading\Entity;

use Symfony\Component\Uid\Uuid;
use Wexample\Pseudocode\Attribute\PseudocodeExport;
use Wexample\SymfonyHelpers\Entity\AbstractEntity;
use Wexample\SymfonyTrading\Enum\TradeSide;

/**
 * An order filled, marked on the candle it filled on: a buy below it, a sell
 * above it. The one closing a trade says what the trade made (`pnl`), which
 * colours it — a gain or a loss. The two orders of one trade share its name
 * (`trade`): the chart draws the trade between them, from the one to the
 * other.
 *
 * An entity without an ORM mapping, as `Candle`: computed when asked for.
 */
#[PseudocodeExport(inherited: true)]
class TradeMarker extends AbstractEntity
{
    /** Fixed namespace the identity is hashed under: the same marker asked twice is the same entity. */
    public const ID_NAMESPACE = '282633b1-70e3-4a8c-be13-8991f1c9f209';

    /** The chart it belongs to, as its provider names it. */
    protected string $chart;

    /** When the order filled, in seconds since the epoch, UTC. */
    protected int $time;

    /** `buy` or `sell` (TradeSide). */
    protected string $side;

    /** The price it filled at. */
    protected float $price;

    /** Closing a trade: what the trade made, fees included; null on an opening order. */
    protected ?float $pnl = null;

    /** Written beside the marker, already worded; none when null. */
    protected ?string $label = null;

    /** The trade it opens or closes, by a name its provider gives it, shared by the trade's two orders; null for an order standing alone. */
    protected ?string $trade = null;

    public function __construct(
        string $chart,
        int $time,
        TradeSide $side,
        float $price,
    ) {
        parent::__construct();

        $this->chart = $chart;
        $this->time = $time;
        $this->side = $side->value;
        $this->price = $price;

        $this->setId(self::idFor($chart, $time, $side, $price));
    }

    /**
     * Its identity: the chart, the time, the side and the price — and the
     * trade it belongs to when it has one, two trades opened or closed at the
     * same moment and price being two markers.
     */
    public static function idFor(
        string $chart,
        int $time,
        TradeSide $side,
        float $price,
        ?string $trade = null,
    ): Uuid {
        return Uuid::v5(Uuid::fromString(self::ID_NAMESPACE), $chart."\0".$time."\0".$side->value."\0".$price.(null === $trade ? '' : "\0".$trade));
    }

    public function getChart(): string
    {
        return $this->chart;
    }

    public function getTime(): int
    {
        return $this->time;
    }

    public function getSide(): string
    {
        return $this->side;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getPnl(): ?float
    {
        return $this->pnl;
    }

    public function setPnl(?float $pnl): self
    {
        $this->pnl = $pnl;

        return $this;
    }

    public function getLabel(): ?string
    {
        return $this->label;
    }

    public function setLabel(?string $label): self
    {
        $this->label = $label;

        return $this;
    }

    public function getTrade(): ?string
    {
        return $this->trade;
    }

    public function setTrade(?string $trade): self
    {
        $this->trade = $trade;
        $this->setId(self::idFor($this->chart, $this->time, TradeSide::from($this->side), $this->price, $trade));

        return $this;
    }
}
