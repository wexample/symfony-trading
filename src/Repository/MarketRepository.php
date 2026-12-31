<?php

namespace Wexample\SymfonyTrading\Repository;

use Wexample\SymfonyHelpers\Repository\AbstractRepository;
use Wexample\SymfonyRemoteMarketBroker\Enum\StockExchange;
use Wexample\SymfonyTrading\Entity\Market;
use Wexample\SymfonyTrading\Entity\Traits\Manipulator\MarketManipulatorTrait;

class MarketRepository extends AbstractRepository
{
    use MarketManipulatorTrait;

    /** @return array<string, Market> that broker's markets, by symbol */
    public function bySymbolAt(string $broker): array
    {
        $markets = [];
        foreach ($this->findBy(['broker' => $broker]) as $market) {
            $markets[$market->getSymbol()] = $market;
        }

        return $markets;
    }

    /**
     * Those of the given broker and symbol pairs that are known, by their key
     * (`Market::keyOf`): what a list of positions or orders links its markets
     * with.
     *
     * @param list<array{0: string, 1: string}> $pairs broker, symbol
     *
     * @return array<string, Market>
     */
    public function byKeys(array $pairs): array
    {
        if ([] === $pairs) {
            return [];
        }
        $query = $this->createQueryBuilder('market');
        foreach (array_values($pairs) as $index => [$broker, $symbol]) {
            $query->orWhere(sprintf('(market.broker = :broker%1$d AND market.symbol = :symbol%1$d)', $index))
                ->setParameter('broker'.$index, $broker)
                ->setParameter('symbol'.$index, $symbol);
        }
        $markets = [];
        foreach ($query->getQuery()->getResult() as $market) {
            $markets[Market::keyOf($market->getBroker(), $market->getSymbol())] = $market;
        }

        return $markets;
    }

    /** @return list<string> the brokers markets are kept for, in order */
    public function brokers(): array
    {
        return array_column(
            $this->createQueryBuilder('market')
                ->select('DISTINCT market.broker AS broker')
                ->orderBy('market.broker')
                ->getQuery()
                ->getArrayResult(),
            'broker'
        );
    }

    /** @return list<StockExchange> where markets are told to be quoted, by name */
    public function exchanges(): array
    {
        $exchanges = array_column(
            $this->createQueryBuilder('market')
                ->select('DISTINCT market.exchange AS exchange')
                ->where('market.exchange IS NOT NULL')
                ->getQuery()
                ->getArrayResult(),
            'exchange'
        );
        usort($exchanges, static fn (StockExchange $first, StockExchange $second): int => $first->name <=> $second->name);

        return $exchanges;
    }
}
