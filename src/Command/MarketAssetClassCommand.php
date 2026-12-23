<?php

namespace Wexample\SymfonyTrading\Command;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Wexample\SymfonyTrading\Enum\AssetClass;
use Wexample\SymfonyTrading\Repository\MarketRepository;

/**
 * What the asset of some markets of a broker is (`Market::setAssetClass()`),
 * set at once — `none` to say nothing again —: many markets classed from a
 * list rather than one page at a time.
 *
 *     php bin/console trading:market:asset-class hyperliquid commodity xyz:GOLD xyz:SILVER [--dry]
 *
 * A symbol the broker does not list is said and passed; `--dry` says what
 * would change, nothing written.
 */
#[AsCommand(name: 'trading:market:asset-class', description: 'Set the asset class of markets of a broker, by their symbols.')]
final class MarketAssetClassCommand extends Command
{
    private const string NONE = 'none';

    public function __construct(
        private readonly MarketRepository $marketRepository,
        private readonly EntityManagerInterface $entityManager,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('broker', InputArgument::REQUIRED, 'The broker the markets are listed at.')
            ->addArgument('class', InputArgument::REQUIRED, 'An asset class ('.implode(', ', array_map(static fn (AssetClass $one): string => $one->value, AssetClass::cases())).'), or none.')
            ->addArgument('symbols', InputArgument::REQUIRED | InputArgument::IS_ARRAY, 'The markets, by their symbols at the broker.')
            ->addOption('dry', null, InputOption::VALUE_NONE, 'Say what would change, write nothing.');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $name = (string) $input->getArgument('class');
        $class = AssetClass::tryFrom($name);
        if (null === $class && self::NONE !== $name) {
            $output->writeln(sprintf('<error>No asset class « %s ».</error>', $name));

            return Command::INVALID;
        }

        $markets = $this->marketRepository->bySymbolAt((string) $input->getArgument('broker'));
        foreach ($input->getArgument('symbols') as $symbol) {
            $market = $markets[$symbol] ?? null;
            if (null === $market) {
                $output->writeln(sprintf('%s: not listed at the broker, passed.', $symbol));

                continue;
            }
            $before = $market->getAssetClass()?->value ?? self::NONE;
            $output->writeln(sprintf('%s: %s', $symbol, $before === $name ? $name : $before.' → '.$name));
            $market->setAssetClass($class);
        }

        if (! $input->getOption('dry')) {
            $this->entityManager->flush();
        }

        return Command::SUCCESS;
    }
}
