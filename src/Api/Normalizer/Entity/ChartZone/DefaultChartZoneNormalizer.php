<?php

namespace Wexample\SymfonyTrading\Api\Normalizer\Entity\ChartZone;

use ArrayObject;
use Wexample\SymfonyHelpers\Entity\AbstractEntity;
use Wexample\SymfonyHelpers\Interface\NormalizableDataInterface;
use Wexample\SymfonyHelpers\Normalizer\AbstractEntityNormalizer;
use Wexample\SymfonyTrading\Api\Dto\PublicChartZoneDto;
use Wexample\SymfonyTrading\Entity\ChartZone;
use Wexample\SymfonyTrading\Entity\Traits\Manipulator\ChartZoneManipulatorTrait;

class DefaultChartZoneNormalizer extends AbstractEntityNormalizer
{
    use ChartZoneManipulatorTrait;

    public function normalizeEntity(
        ChartZone|AbstractEntity $entity,
        ?string $format = null,
        array $context = []
    ): array|string|int|float|bool|ArrayObject|NormalizableDataInterface|null {
        return PublicChartZoneDto::fromEntity($entity);
    }
}
