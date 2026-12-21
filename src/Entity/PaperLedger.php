<?php

namespace Wexample\SymfonyTrading\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Wexample\Pseudocode\Attribute\PseudocodeExport;
use Wexample\SymfonyHelpers\Entity\AbstractEntity;
use Wexample\SymfonyTrading\Repository\PaperLedgerRepository;

/**
 * What a simulated account holds, kept from one start of its engine to the
 * next: its cash, its positions, its resting orders, its fills — the state of
 * a paper broker, as plain data. Written by the account's engine alone; an
 * application reads the account through the journal, not here.
 *
 * Exported with its table and columns (assets/data/entity/paper_ledger.json):
 * wexample-trading writes it through the entity it generates from it.
 */
#[ORM\Entity(repositoryClass: PaperLedgerRepository::class)]
#[ORM\Table(name: 'trading_paper_ledger')]
#[ORM\UniqueConstraint(name: 'trading_paper_ledger_uniq_account', columns: ['account'])]
#[PseudocodeExport(inherited: true)]
class PaperLedger extends AbstractEntity
{
    /** The simulated account, as the application names its engines' accounts. */
    #[ORM\Column(type: Types::STRING, length: 64)]
    protected string $account;

    /**
     * @var array<string, mixed>
     */
    #[ORM\Column(type: Types::JSON)]
    protected array $state = [];

    /** UTC. */
    #[ORM\Column(name: 'date_updated', type: Types::DATETIME_IMMUTABLE)]
    protected \DateTimeImmutable $dateUpdated;

    public function getAccount(): string
    {
        return $this->account;
    }

    /**
     * @return array<string, mixed>
     */
    public function getState(): array
    {
        return $this->state;
    }

    public function getDateUpdated(): \DateTimeImmutable
    {
        return $this->dateUpdated;
    }
}
