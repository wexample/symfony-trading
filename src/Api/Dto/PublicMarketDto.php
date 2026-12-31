<?php

namespace Wexample\SymfonyTrading\Api\Dto;

use Wexample\SymfonyApi\Api\Dto\AbstractEntityDto;
use Wexample\SymfonyHelpers\Entity\AbstractEntity;
use Wexample\SymfonyTrading\Entity\Market;

/** A market as it goes on the wire: what a list of a catalog reads. */
class PublicMarketDto extends AbstractEntityDto
{
    public string $broker;

    public string $symbol;

    public string $baseAsset;

    public string $quoteAsset;

    public string $kind;

    /** What its asset is (`AssetClass`), none until the application says. */
    public ?string $assetClass;

    /** Where the share behind it is quoted (`StockExchange`), none until the application says. */
    public ?string $exchange;

    public ?string $minNotional;

    public ?int $maxLeverage;

    public bool $listed;

    public string $dateUpdated;

    /**
     * @param Market $entity
     */
    public static function fromEntity(AbstractEntity $entity): self
    {
        $dto = parent::fromEntity($entity);

        $dto->broker = $entity->getBroker();
        $dto->symbol = $entity->getSymbol();
        $dto->baseAsset = $entity->getBaseAsset();
        $dto->quoteAsset = $entity->getQuoteAsset();
        $dto->kind = $entity->getKind()->value;
        $dto->assetClass = $entity->getAssetClass()?->value;
        $dto->exchange = $entity->getExchange()?->value;
        $dto->minNotional = $entity->getMinNotional();
        $dto->maxLeverage = $entity->getMaxLeverage();
        $dto->listed = $entity->isListed();
        $dto->dateUpdated = $entity->getDateUpdated()->format(\DateTimeInterface::ATOM);

        return $dto;
    }
}
