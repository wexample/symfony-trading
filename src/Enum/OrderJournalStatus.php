<?php

namespace Wexample\SymfonyTrading\Enum;

/**
 * Where an order of the journal stands — the engine's own account of it, not
 * the broker's:
 *
 * - `sent`: written, then sent; what the broker made of it is not known yet.
 *   The one status a restart has to settle before anything else is sent.
 * - `open`: the broker holds it, resting.
 * - `filled`, `cancelled`, `refused`: how the broker ended it — one
 *   `cancelled` may have been filled in part.
 * - `lost`: the broker never heard of it, and no longer can: what sent it has
 *   expired.
 */
enum OrderJournalStatus: string
{
    case SENT = 'sent';
    case OPEN = 'open';
    case FILLED = 'filled';
    case CANCELLED = 'cancelled';
    case REFUSED = 'refused';
    case LOST = 'lost';

    /** Whether the order may still be at the broker: what is looked at again. */
    public function isLive(): bool
    {
        return self::SENT === $this || self::OPEN === $this;
    }
}
