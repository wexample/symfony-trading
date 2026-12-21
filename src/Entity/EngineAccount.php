<?php

namespace Wexample\SymfonyTrading\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Wexample\Pseudocode\Attribute\PseudocodeExport;
use Wexample\SymfonyHelpers\Entity\AbstractEntity;
use Wexample\SymfonyTrading\Enum\EngineHold;
use Wexample\SymfonyTrading\Repository\EngineAccountRepository;

/**
 * An account an engine may run for, and how (`hold`): the one setting that
 * says who acts on it. Set by the application — its operator —, read by
 * everything else: whoever decides writes an intent for an account held and
 * nothing for one that is not, and whatever starts engines starts one for each
 * account observed or held.
 *
 * An account with no row is not held.
 *
 * Exported with its table and columns (assets/data/entity/engine_account.json):
 * wexample-trading reads it through the entity it generates from it.
 */
#[ORM\Entity(repositoryClass: EngineAccountRepository::class)]
#[ORM\Table(name: 'trading_engine_account')]
#[ORM\UniqueConstraint(name: 'trading_engine_account_uniq_account', columns: ['account'])]
#[PseudocodeExport(inherited: true)]
class EngineAccount extends AbstractEntity
{
    /** The account, as the application names its engines' accounts. */
    #[ORM\Column(type: Types::STRING, length: 64)]
    protected string $account;

    /** none, observing or holding (EngineHold). */
    #[ORM\Column(type: Types::STRING, length: 16)]
    protected string $hold = EngineHold::NONE->value;

    /** UTC. */
    #[ORM\Column(name: 'date_updated', type: Types::DATETIME_IMMUTABLE)]
    protected \DateTimeImmutable $dateUpdated;

    public function __construct(string $account, EngineHold $hold = EngineHold::NONE)
    {
        parent::__construct();
        $this->account = $account;
        $this->hold = $hold->value;
        $this->dateUpdated = new \DateTimeImmutable('now', new \DateTimeZone('UTC'));
    }

    public function getAccount(): string
    {
        return $this->account;
    }

    public function getHold(): EngineHold
    {
        return EngineHold::from($this->hold);
    }

    public function setHold(EngineHold $hold): void
    {
        $this->hold = $hold->value;
        $this->dateUpdated = new \DateTimeImmutable('now', new \DateTimeZone('UTC'));
    }

    public function getDateUpdated(): \DateTimeImmutable
    {
        return $this->dateUpdated;
    }
}
