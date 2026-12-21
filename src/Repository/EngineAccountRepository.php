<?php

namespace Wexample\SymfonyTrading\Repository;

use Wexample\SymfonyHelpers\Repository\AbstractRepository;
use Wexample\SymfonyTrading\Entity\EngineAccount;
use Wexample\SymfonyTrading\Entity\Traits\Manipulator\EngineAccountManipulatorTrait;
use Wexample\SymfonyTrading\Enum\EngineHold;

/**
 * The accounts engines may run for, and how each is held.
 *
 * @method EngineAccount|null find($id, $lockMode = null, $lockVersion = null)
 */
class EngineAccountRepository extends AbstractRepository
{
    use EngineAccountManipulatorTrait;

    /** How an account is held: not at all, for one never set. */
    public function holdOf(string $account): EngineHold
    {
        return $this->findOneBy(['account' => $account])?->getHold() ?? EngineHold::NONE;
    }

    /**
     * Whether an engine is the one acting on that account: what whoever
     * decides asks before writing an intent rather than acting as before.
     */
    public function isHeld(string $account): bool
    {
        return EngineHold::HOLDING === $this->holdOf($account);
    }

    /**
     * An account set to be held that way, its row made the first time. Flushed
     * by whoever calls.
     */
    public function hold(string $account, EngineHold $hold): EngineAccount
    {
        $engineAccount = $this->findOneBy(['account' => $account]);
        if (null === $engineAccount) {
            $engineAccount = new EngineAccount($account, $hold);
            $this->getEntityManager()->persist($engineAccount);
        } else {
            $engineAccount->setHold($hold);
        }

        return $engineAccount;
    }
}
