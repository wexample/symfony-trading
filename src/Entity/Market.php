<?php

namespace Wexample\SymfonyTrading\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Wexample\Pseudocode\Attribute\PseudocodeExport;
use Wexample\SymfonyHelpers\Entity\AbstractEntity;
use Wexample\SymfonyRemoteMarketBroker\Enum\MarketKind;
use Wexample\SymfonyRemoteMarketBroker\Enum\StockExchange;
use Wexample\SymfonyTrading\Enum\AssetClass;
use Wexample\SymfonyTrading\Repository\MarketRepository;

/**
 * A market a broker lists, as it lists it (symfony-remote-market-broker's
 * `ListedMarket`), kept by the catalog (`MarketCatalog`): its symbol is the
 * broker's own — `BTC`, `xyz:GOLD` at Hyperliquid, `BTC-USDT-SWAP` at OKX —,
 * what an order names. One the broker no longer lists stays, `listed` false:
 * what was traded on it still leads to it.
 *
 * Its assets are words, not currencies: `GOLD` or `AAPL` is no money
 * (symfony-money's `Currency`).
 *
 * What its asset is (`assetClass`: crypto, a share, a commodity…) no broker
 * says alike, nor at all for some: told by the application's classifier as
 * the catalog lists it (`MarketAssetClassifierInterface`), set by hand over
 * it; listed again, it keeps it.
 *
 * Where a share, or those of an index, are quoted (`exchange`): the days and
 * the hours it really trades, while its broker trades it around the clock.
 * The application's to tell, as few brokers do; one of none is read as New
 * York's.
 *
 * The market whose long history stands for it (`reference`): a perpetual
 * a broker lists since a few months — gold on Hyperliquid — read on the
 * future it follows for years, with its own hours and jumps. The
 * application's to set too.
 */
#[ORM\Entity(repositoryClass: MarketRepository::class)]
#[ORM\Table(name: 'market')]
#[ORM\UniqueConstraint(name: 'market_uniq_broker_symbol', columns: ['broker', 'symbol'])]
#[PseudocodeExport(inherited: true)]
class Market extends AbstractEntity
{
    /** The broker it is listed at, as the application names its brokers (`hyperliquid`, `okx`). */
    #[ORM\Column(length: 32)]
    protected string $broker;

    #[ORM\Column(length: 64)]
    protected string $symbol;

    #[ORM\Column(length: 32)]
    protected string $baseAsset;

    #[ORM\Column(length: 32)]
    protected string $quoteAsset;

    #[ORM\Column(length: 16, enumType: MarketKind::class)]
    protected MarketKind $kind;

    #[ORM\Column(length: 16, nullable: true, enumType: AssetClass::class)]
    protected ?AssetClass $assetClass = null;

    #[ORM\Column(length: 4, nullable: true, enumType: StockExchange::class)]
    protected ?StockExchange $exchange = null;

    #[ORM\ManyToOne(targetEntity: self::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?Market $reference = null;

    /** The smallest order it takes, in the quote asset. */
    #[ORM\Column(type: Types::DECIMAL, precision: 30, scale: 10, nullable: true)]
    protected ?string $minNotional = null;

    #[ORM\Column(type: Types::SMALLINT, nullable: true)]
    protected ?int $maxLeverage = null;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $listed = true;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    protected \DateTimeImmutable $dateUpdated;

    public function __construct(string $broker, string $symbol)
    {
        parent::__construct();
        $this->broker = $broker;
        $this->symbol = $symbol;
        $this->dateUpdated = new \DateTimeImmutable();
    }

    /** As its broker lists it now. */
    public function list(string $baseAsset, string $quoteAsset, MarketKind $kind, ?string $minNotional, ?float $maxLeverage): void
    {
        $this->baseAsset = $baseAsset;
        $this->quoteAsset = $quoteAsset;
        $this->kind = $kind;
        $this->minNotional = $minNotional;
        $this->maxLeverage = null === $maxLeverage ? null : (int) round($maxLeverage);
        $this->listed = true;
        $this->dateUpdated = new \DateTimeImmutable();
    }

    /** No longer listed at its broker. */
    public function delist(): void
    {
        $this->listed = false;
        $this->dateUpdated = new \DateTimeImmutable();
    }

    public function getBroker(): string
    {
        return $this->broker;
    }

    public function getSymbol(): string
    {
        return $this->symbol;
    }

    public function getBaseAsset(): string
    {
        return $this->baseAsset;
    }

    public function getQuoteAsset(): string
    {
        return $this->quoteAsset;
    }

    public function getKind(): MarketKind
    {
        return $this->kind;
    }

    public function getAssetClass(): ?AssetClass
    {
        return $this->assetClass;
    }

    public function setAssetClass(?AssetClass $assetClass): void
    {
        $this->assetClass = $assetClass;
    }

    public function getExchange(): ?StockExchange
    {
        return $this->exchange;
    }

    public function setExchange(?StockExchange $exchange): void
    {
        $this->exchange = $exchange;
    }

    public function getReference(): ?Market
    {
        return $this->reference;
    }

    public function setReference(?Market $reference): void
    {
        $this->reference = $reference;
    }

    public function getMinNotional(): ?string
    {
        return $this->minNotional;
    }

    public function getMaxLeverage(): ?int
    {
        return $this->maxLeverage;
    }

    public function isListed(): bool
    {
        return $this->listed;
    }

    public function getDateUpdated(): \DateTimeImmutable
    {
        return $this->dateUpdated;
    }

    /** The key a market is found by from what names it — an order, a position: its broker and symbol. */
    public static function keyOf(string $broker, string $symbol): string
    {
        return $broker.'|'.$symbol;
    }
}
