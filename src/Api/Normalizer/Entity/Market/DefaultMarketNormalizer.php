<?php

namespace Wexample\SymfonyTrading\Api\Normalizer\Entity\Market;

use ArrayObject;
use Wexample\SymfonyHelpers\Entity\AbstractEntity;
use Wexample\SymfonyHelpers\Interface\NormalizableDataInterface;
use Wexample\SymfonyHelpers\Normalizer\AbstractEntityNormalizer;
use Wexample\SymfonyTrading\Api\Dto\PublicMarketDto;
use Wexample\SymfonyTrading\Entity\Market;
use Wexample\SymfonyTrading\Entity\Traits\Manipulator\MarketManipulatorTrait;

class DefaultMarketNormalizer extends AbstractEntityNormalizer
{
    use MarketManipulatorTrait;

    public function normalizeEntity(
        Market|AbstractEntity $entity,
        ?string $format = null,
        array $context = []
    ): array|string|int|float|bool|ArrayObject|NormalizableDataInterface|null {
        return PublicMarketDto::fromEntity($entity);
    }
}
