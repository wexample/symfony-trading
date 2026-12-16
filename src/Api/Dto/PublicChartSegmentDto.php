<?php

namespace Wexample\SymfonyTrading\Api\Dto;

use Wexample\SymfonyApi\Api\Dto\AbstractEntityDto;
use Wexample\SymfonyHelpers\Entity\AbstractEntity;
use Wexample\SymfonyTrading\Entity\ChartSegment;

/** A chart segment as it goes on the wire: what the market chart draws over its candles. */
class PublicChartSegmentDto extends AbstractEntityDto
{
    public string $chart;

    public string $series;

    public int $from;

    public int $to;

    public float $start;

    public float $end;

    public ?string $label;

    public ?string $color;

    /**
     * @param ChartSegment $entity
     */
    public static function fromEntity(AbstractEntity $entity): self
    {
        $dto = parent::fromEntity($entity);

        $dto->chart = $entity->getChart();
        $dto->series = $entity->getSeries();
        $dto->from = $entity->getFrom();
        $dto->to = $entity->getTo();
        $dto->start = $entity->getStart();
        $dto->end = $entity->getEnd();
        $dto->label = $entity->getLabel();
        $dto->color = $entity->getColor();

        return $dto;
    }
}
