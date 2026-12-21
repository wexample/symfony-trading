<?php

namespace Wexample\SymfonyTrading\Enum;

/**
 * What an order does for its lot: its `entry` opens it, its `exit` closes it
 * at the market, its `stop` and its `target` rest at the broker to close it
 * there.
 */
enum OrderPurpose: string
{
    case ENTRY = 'entry';
    case EXIT = 'exit';
    case STOP = 'stop';
    case TARGET = 'target';
}
