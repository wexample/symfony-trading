<?php

namespace Wexample\SymfonyTrading\Enum;

/**
 * What a market's asset is, whatever the contract it is traded through
 * (`MarketKind`): gold is a commodity on a perpetual as on a CFD. What a
 * portfolio is split by — so much in crypto, so much in shares.
 */
enum AssetClass: string
{
    /** A crypto-currency. */
    case CRYPTO = 'crypto';

    /** A share, or a fund quoted as one. */
    case STOCK = 'stock';

    /** A stock index. */
    case INDEX = 'index';

    /** A metal, an energy, a crop. */
    case COMMODITY = 'commodity';

    /** A currency against another. */
    case FOREX = 'forex';

    /** An interest rate — a government bond's yield over two, ten, thirty years. */
    case RATE = 'rate';
}
