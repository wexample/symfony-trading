<?php

namespace Wexample\SymfonyTrading\Service;

use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Wexample\SymfonyRemoteMarketBroker\Class\ListedMarket;
use Wexample\SymfonyRemoteMarketBroker\Interface\MarketListReaderInterface;
use Wexample\SymfonyTrading\Entity\Market;
use Wexample\SymfonyTrading\Interface\MarketAssetClassifierInterface;
use Wexample\SymfonyTrading\Interface\MarketCatalogSourceInterface;
use Wexample\SymfonyTrading\Repository\MarketRepository;

/**
 * The markets of the brokers the application names (`MarketCatalogSourceInterface`),
 * kept as each lists them (`Market`): one new created, one changed updated,
 * one no longer listed marked so. A broker out of reach is said and passed:
 * its markets stay as they were. Without a source, nothing is read.
 *
 * Each one of no asset class yet given the one the application's classifier
 * tells (`MarketAssetClassifierInterface`) — one no longer listed too, from
 * what is kept of it —; one set already — by hand — kept.
 */
final readonly class MarketCatalog
{
    public function __construct(
        private MarketRepository $marketRepository,
        private EntityManagerInterface $entityManager,
        private LoggerInterface $logger,
        private ?MarketCatalogSourceInterface $source = null,
        private ?MarketAssetClassifierInterface $classifier = null,
    ) {
    }

    /** @return list<string> what was read, a line a broker */
    public function sync(): array
    {
        $said = [];

        foreach ($this->source?->getCatalogBrokers() ?? [] as $name => $broker) {
            if (! $broker instanceof MarketListReaderInterface) {
                continue;
            }

            try {
                $known = $this->marketRepository->bySymbolAt($name);
                $listed = [];

                foreach ($broker->readMarkets() as $listing) {
                    $market = $known[$listing->symbol] ?? new Market($name, $listing->symbol);
                    $market->list($listing->baseAsset, $listing->quoteAsset, $listing->kind, $listing->minNotional, $listing->maxLeverage);
                    if (null === $market->getAssetClass()) {
                        $market->setAssetClass($this->classifier?->classify($name, $listing));
                    }
                    $this->entityManager->persist($market);
                    $listed[$listing->symbol] = true;
                }

                $delisted = 0;
                foreach ($known as $symbol => $market) {
                    if (isset($listed[$symbol])) {
                        continue;
                    }
                    if ($market->isListed()) {
                        $market->delist();
                        ++$delisted;
                    }
                    if (null === $market->getAssetClass()) {
                        $market->setAssetClass($this->classifier?->classify($name, new ListedMarket($symbol, $market->getBaseAsset(), $market->getQuoteAsset(), $market->getKind())));
                    }
                }

                $this->entityManager->flush();
                $said[] = sprintf('%s: %d listed, %d new, %d no longer', $name, count($listed), count(array_diff_key($listed, $known)), $delisted);
            } catch (\Throwable $exception) {
                $this->logger->warning('Markets: {broker} could not be read: {message}', ['broker' => $name, 'message' => $exception->getMessage()]);
                $said[] = sprintf('%s: not read — %s', $name, $exception->getMessage());
            }
        }

        return $said;
    }
}
