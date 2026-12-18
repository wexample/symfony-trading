<?php

namespace Wexample\SymfonyTrading\Api\Dto;

use Wexample\SymfonyApi\Api\Dto\AbstractEntityDto;
use Wexample\SymfonyHelpers\Entity\AbstractEntity;
use Wexample\SymfonyTrading\Entity\ChartZone;

/** A chart zone as it goes on the wire: what the market chart draws over its candles. */
class PublicChartZoneDto extends AbstractEntityDto
{
    public string $chart;

    public string $series;

    public int $from;

    public ?int $to;

    public float $low;

    public float $high;

    public ?string $label;

    public ?string $color;

    public ?float $opacity;

    public bool $band;

    /**
     * @param ChartZone $entity
     */
    public static function fromEntity(AbstractEntity $entity): self
    {
        $dto = parent::fromEntity($entity);

        $dto->chart = $entity->getChart();
        $dto->series = $entity->getSeries();
        $dto->from = $entity->getFrom();
        $dto->to = $entity->getTo();
        $dto->low = $entity->getLow();
        $dto->high = $entity->getHigh();
        $dto->label = $entity->getLabel();
        $dto->color = $entity->getColor();
        $dto->opacity = $entity->getOpacity();
        $dto->band = $entity->isBand();

        return $dto;
    }
}
