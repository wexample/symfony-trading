<?php

namespace Wexample\SymfonyTrading\Api\Normalizer\Entity\ChartSegment;

use ArrayObject;
use Wexample\SymfonyHelpers\Entity\AbstractEntity;
use Wexample\SymfonyHelpers\Interface\NormalizableDataInterface;
use Wexample\SymfonyHelpers\Normalizer\AbstractEntityNormalizer;
use Wexample\SymfonyTrading\Api\Dto\PublicChartSegmentDto;
use Wexample\SymfonyTrading\Entity\ChartSegment;
use Wexample\SymfonyTrading\Entity\Traits\Manipulator\ChartSegmentManipulatorTrait;

class DefaultChartSegmentNormalizer extends AbstractEntityNormalizer
{
    use ChartSegmentManipulatorTrait;

    public function normalizeEntity(
        ChartSegment|AbstractEntity $entity,
        ?string $format = null,
        array $context = []
    ): array|string|int|float|bool|ArrayObject|NormalizableDataInterface|null {
        return PublicChartSegmentDto::fromEntity($entity);
    }
}
