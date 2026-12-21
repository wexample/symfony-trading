<?php

namespace Wexample\SymfonyTrading\Enum;

/**
 * What an intent asks of the account's engine, about one lot: `open` it, at
 * the market; `close` it, at the market; `rest` the prices it is to close at
 * at the broker — its stop, its target, none to take them off.
 */
enum OrderIntentAction: string
{
    case OPEN = 'open';
    case CLOSE = 'close';
    case REST = 'rest';
}
