<?php

namespace Wexample\SymfonyTrading\Repository;

use Wexample\SymfonyHelpers\Repository\AbstractRepository;
use Wexample\SymfonyTrading\Entity\Order;
use Wexample\SymfonyTrading\Entity\Traits\Manipulator\OrderManipulatorTrait;

/**
 * The journal of the orders the accounts' engines sent: written by them, read
 * here.
 *
 * @method Order|null find($id, $lockMode = null, $lockVersion = null)
 */
class OrderRepository extends AbstractRepository
{
    use OrderManipulatorTrait;

    /**
     * The orders sent for one lot, the latest first.
     *
     * @return list<Order>
     */
    public function findOfSubject(string $subject): array
    {
        return $this->findBy(['subject' => $subject], ['id' => 'DESC']);
    }
}
