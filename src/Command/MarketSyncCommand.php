<?php

namespace Wexample\SymfonyTrading\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Wexample\SymfonyTrading\Service\MarketCatalog;

/** The brokers' markets read and kept now (`MarketCatalog`), as an application's schedule does each day. */
#[AsCommand(name: 'trading:market:sync', description: 'Read and keep the markets of the brokers the application names.')]
final class MarketSyncCommand extends Command
{
    public function __construct(
        private readonly MarketCatalog $marketCatalog,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        foreach ($this->marketCatalog->sync() as $line) {
            $output->writeln($line);
        }

        return Command::SUCCESS;
    }
}
