<?php

namespace Wexample\SymfonyTrading\Repository;

use Wexample\SymfonyHelpers\Repository\AbstractRepository;
use Wexample\SymfonyTrading\Entity\Fill;
use Wexample\SymfonyTrading\Entity\Order;
use Wexample\SymfonyTrading\Entity\Traits\Manipulator\FillManipulatorTrait;

/**
 * The executions of the accounts the engines run: written by them, read here.
 *
 * @method Fill|null find($id, $lockMode = null, $lockVersion = null)
 */
class FillRepository extends AbstractRepository
{
    use FillManipulatorTrait;

    /**
     * What filled one order, the oldest first.
     *
     * @return list<Fill>
     */
    public function findOfOrder(Order $order): array
    {
        return $this->findBy(['order' => $order], ['dateExecuted' => 'ASC', 'id' => 'ASC']);
    }
}
