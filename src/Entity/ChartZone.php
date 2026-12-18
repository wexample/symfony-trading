<?php

namespace Wexample\SymfonyTrading\Entity;

use Symfony\Component\Uid\Uuid;
use Wexample\Pseudocode\Attribute\PseudocodeExport;
use Wexample\SymfonyHelpers\Entity\AbstractEntity;

/**
 * A zone drawn over a market's candles, between two prices (`low`,
 * `high`), from a moment (`from`) to another (`to`) — or on to the last
 * candle while it stands, none given —: a gap the price left, a block it
 * turned from, the wick of a sweep. Zones of one kind share their
 * `series`, which the chart keeps them by; `label` written in its corner.
 * A stretch of time rather than of prices — a day, a session — is a band
 * (`band`): drawn the whole height of the prices, whatever they are, its two
 * prices then telling it from another only.
 *
 * An entity without an ORM mapping, as `Candle`: computed when asked for.
 */
#[PseudocodeExport(inherited: true)]
class ChartZone extends AbstractEntity
{
    /** Fixed namespace the identity is hashed under: the same zone asked twice is the same entity. */
    public const ID_NAMESPACE = 'c0abaeca-047d-4bcb-adb2-2ca7c3ba15a9';

    /** The chart it belongs to, as its provider names it. */
    protected string $chart;

    /** The kind of zone it is one of, by key: what the chart keeps zones by. */
    protected string $series;

    /** When it starts, in seconds since the epoch, UTC: the opening of its first candle. */
    protected int $from;

    /** When it ends, the opening of its last candle; null while it still stands, drawn on to the last candle. */
    protected ?int $to = null;

    protected float $low;

    protected float $high;

    /** Written in its corner, already worded; none when null. */
    protected ?string $label = null;

    /** A category of the design system palette: `mint`, `plum`…; the accent when null. */
    protected ?string $color = null;

    /** How solid its ground is, from 0 to 1 — a zone that matters more, darker —; the chart's own when null. */
    protected ?float $opacity = null;

    /** Drawn the whole height of the prices, its two prices aside: a stretch of time. */
    protected bool $band = false;

    public function __construct(
        string $chart,
        string $series,
        int $from,
        float $low,
        float $high,
    ) {
        parent::__construct();

        $this->chart = $chart;
        $this->series = $series;
        $this->from = $from;
        $this->low = min($low, $high);
        $this->high = max($low, $high);

        $this->setId(self::idFor($chart, $series, $from, $this->low, $this->high));
    }

    public static function idFor(
        string $chart,
        string $series,
        int $from,
        float $low,
        float $high,
    ): Uuid {
        return Uuid::v5(Uuid::fromString(self::ID_NAMESPACE), $chart."\0".$series."\0".$from."\0".$low."\0".$high);
    }

    public function getChart(): string
    {
        return $this->chart;
    }

    public function getSeries(): string
    {
        return $this->series;
    }

    public function getFrom(): int
    {
        return $this->from;
    }

    public function getTo(): ?int
    {
        return $this->to;
    }

    public function setTo(?int $to): self
    {
        $this->to = $to;

        return $this;
    }

    public function getLow(): float
    {
        return $this->low;
    }

    public function getHigh(): float
    {
        return $this->high;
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

    public function getColor(): ?string
    {
        return $this->color;
    }

    public function setColor(?string $color): self
    {
        $this->color = $color;

        return $this;
    }

    public function getOpacity(): ?float
    {
        return $this->opacity;
    }

    public function setOpacity(?float $opacity): self
    {
        $this->opacity = null === $opacity ? null : max(0.0, min(1.0, $opacity));

        return $this;
    }

    public function isBand(): bool
    {
        return $this->band;
    }

    public function setBand(bool $band): self
    {
        $this->band = $band;

        return $this;
    }
}
