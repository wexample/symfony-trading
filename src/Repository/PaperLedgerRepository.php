<?php

namespace Wexample\SymfonyTrading\Repository;

use Wexample\SymfonyHelpers\Repository\AbstractRepository;
use Wexample\SymfonyTrading\Entity\PaperLedger;
use Wexample\SymfonyTrading\Entity\Traits\Manipulator\PaperLedgerManipulatorTrait;

/**
 * The simulated accounts' states: written by their engines, read here.
 *
 * @method PaperLedger|null find($id, $lockMode = null, $lockVersion = null)
 */
class PaperLedgerRepository extends AbstractRepository
{
    use PaperLedgerManipulatorTrait;
}
