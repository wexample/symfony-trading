<?php

namespace Wexample\SymfonyTrading\Repository;

use Wexample\SymfonyHelpers\Repository\AbstractRepository;
use Wexample\SymfonyTrading\Entity\OrderIntent;
use Wexample\SymfonyTrading\Entity\Traits\Manipulator\OrderIntentManipulatorTrait;
use Wexample\SymfonyTrading\Enum\OrderIntentAction;
use Wexample\SymfonyTrading\Enum\OrderIntentStatus;

/**
 * The intents asked of the accounts' engines: written here by whoever decides,
 * ended by the engines.
 *
 * @method OrderIntent|null find($id, $lockMode = null, $lockVersion = null)
 */
class OrderIntentRepository extends AbstractRepository
{
    use OrderIntentManipulatorTrait;

    /**
     * Whether that lot has an intent of that action still waiting: what keeps
     * a decider from asking twice what its account's engine has not answered
     * yet.
     */
    public function hasPending(string $subject, OrderIntentAction $action): bool
    {
        return null !== $this->findOneBy(['subject' => $subject, 'action' => $action->value, 'status' => OrderIntentStatus::PENDING->value]);
    }

    /**
     * The intents about one lot, the latest first: what a page shows of what
     * was asked for it.
     *
     * @return list<OrderIntent>
     */
    public function findOfSubject(string $subject): array
    {
        return $this->findBy(['subject' => $subject], ['id' => 'DESC']);
    }
}
