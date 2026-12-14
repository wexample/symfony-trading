<?php

namespace Wexample\SymfonyTrading\Interface;

use Wexample\SymfonyRemoteMarketBroker\Interface\BrokerInterface;

/**
 * The brokers whose markets the catalog keeps (`MarketCatalog`): which ones,
 * and a client of each, is the application's to say — the accounts it holds,
 * the ones it trades at. A broker whose client does not read its markets
 * (`MarketListReaderInterface`) is passed.
 */
interface MarketCatalogSourceInterface
{
    /** @return iterable<string, BrokerInterface> a client by broker, keyed as a market names its broker */
    public function getCatalogBrokers(): iterable;
}
