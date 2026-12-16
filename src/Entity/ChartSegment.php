<?php

namespace Wexample\SymfonyTrading\Entity;

use Symfony\Component\Uid\Uuid;
use Wexample\Pseudocode\Attribute\PseudocodeExport;
use Wexample\SymfonyHelpers\Entity\AbstractEntity;

/**
 * A straight line drawn over a market's candles, from a price at a moment
 * (`from`, `start`) to another price at another (`to`, `end`): a trend
 * line under the lows, or above the highs. Segments of one kind share
 * their `series`, which the chart keeps them by; `label` written at its
 * end.
 *
 * An entity without an ORM mapping, as `Candle`: computed when asked for.
 */
#[PseudocodeExport(inherited: true)]
class ChartSegment extends AbstractEntity
{
    /** Fixed namespace the identity is hashed under: the same segment asked twice is the same entity. */
    public const ID_NAMESPACE = 'fd439575-48b5-44dc-974f-e76361de0b41';

    /** The chart it belongs to, as its provider names it. */
    protected string $chart;

    /** The kind of segment it is one of, by key: what the chart keeps segments by. */
    protected string $series;

    /** When it starts, in seconds since the epoch, UTC: the opening of its first candle. */
    protected int $from;

    /** When it ends, the opening of its last candle. */
    protected int $to;

    /** The price it starts at. */
    protected float $start;

    /** The price it ends at. */
    protected float $end;

    /** Written at its end, already worded; none when null. */
    protected ?string $label = null;

    /** A category of the design system palette: `mint`, `plum`…; the accent when null. */
    protected ?string $color = null;

    public function __construct(
        string $chart,
        string $series,
        int $from,
        float $start,
        int $to,
        float $end,
    ) {
        parent::__construct();

        $this->chart = $chart;
        $this->series = $series;
        $this->from = $from;
        $this->start = $start;
        $this->to = $to;
        $this->end = $end;

        $this->setId(self::idFor($chart, $series, $from, $start, $to, $end));
    }

    public static function idFor(
        string $chart,
        string $series,
        int $from,
        float $start,
        int $to,
        float $end,
    ): Uuid {
        return Uuid::v5(Uuid::fromString(self::ID_NAMESPACE), $chart."\0".$series."\0".$from."\0".$start."\0".$to."\0".$end);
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

    public function getTo(): int
    {
        return $this->to;
    }

    public function getStart(): float
    {
        return $this->start;
    }

    public function getEnd(): float
    {
        return $this->end;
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
}
