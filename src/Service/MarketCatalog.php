<?php

namespace Wexample\SymfonyTrading\Service;

use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Wexample\SymfonyRemoteMarketBroker\Interface\MarketListReaderInterface;
use Wexample\SymfonyTrading\Entity\Market;
use Wexample\SymfonyTrading\Interface\MarketCatalogSourceInterface;
use Wexample\SymfonyTrading\Repository\MarketRepository;

/**
 * The markets of the brokers the application names (`MarketCatalogSourceInterface`),
 * kept as each lists them (`Market`): one new created, one changed updated,
 * one no longer listed marked so. A broker out of reach is said and passed:
 * its markets stay as they were. Without a source, nothing is read.
 */
final readonly class MarketCatalog
{
    public function __construct(
        private MarketRepository $marketRepository,
        private EntityManagerInterface $entityManager,
        private LoggerInterface $logger,
        private ?MarketCatalogSourceInterface $source = null,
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
                    $this->entityManager->persist($market);
                    $listed[$listing->symbol] = true;
                }

                $delisted = 0;
                foreach ($known as $symbol => $market) {
                    if (! isset($listed[$symbol]) && $market->isListed()) {
                        $market->delist();
                        ++$delisted;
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
