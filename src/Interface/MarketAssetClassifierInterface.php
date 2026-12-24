<?php

namespace Wexample\SymfonyTrading\Interface;

use Wexample\SymfonyRemoteMarketBroker\Class\ListedMarket;
use Wexample\SymfonyTrading\Enum\AssetClass;

/**
 * What a market's asset is, said as the catalog lists it (`MarketCatalog`):
 * from what its broker answered (`ListedMarket::$data` — OKX says the
 * category of each instrument), from its kind (a share, a currency pair),
 * or from what the application knows of the broker's markets. The
 * application's to write, as it knows its brokers; none when it cannot
 * tell.
 */
interface MarketAssetClassifierInterface
{
    public function classify(string $broker, ListedMarket $listing): ?AssetClass;
}
