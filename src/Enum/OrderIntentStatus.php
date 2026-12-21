<?php

namespace Wexample\SymfonyTrading\Enum;

/**
 * Where an intent stands. Whoever asks writes it `pending`, and nothing more:
 * the account's engine alone says how it ended — `done`; `refused`, with why;
 * `superseded`, a later one about the same lot having taken its place before
 * it was acted on.
 */
enum OrderIntentStatus: string
{
    case PENDING = 'pending';
    case DONE = 'done';
    case REFUSED = 'refused';
    case SUPERSEDED = 'superseded';
}
