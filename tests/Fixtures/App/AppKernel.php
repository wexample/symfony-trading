<?php

namespace Wexample\SymfonyTrading\Tests\Fixtures\App;

use Nelmio\ApiDocBundle\NelmioApiDocBundle;
use Symfony\Bundle\MonologBundle\MonologBundle;
use Wexample\SymfonyApi\WexampleSymfonyApiBundle;
use Wexample\SymfonyLoader\WexampleSymfonyLoaderBundle;
use Wexample\SymfonyRemote\WexampleSymfonyRemoteBundle;
use Wexample\SymfonyRemoteMarketBroker\WexampleSymfonyRemoteMarketBrokerBundle;
use Wexample\SymfonySecurity\WexampleSymfonySecurityBundle;
use Wexample\SymfonyTesting\Tests\Fixtures\AbstractFixtureKernel;
use Wexample\SymfonyTrading\WexampleSymfonyTradingBundle;
use Wexample\SymfonyTranslations\WexampleSymfonyTranslationsBundle;

class AppKernel extends AbstractFixtureKernel
{
    protected function getFixtureDir(): string
    {
        return __DIR__;
    }

    protected function getExtraBundles(): iterable
    {
        return [
            new MonologBundle(),
            new WexampleSymfonySecurityBundle(),
            new NelmioApiDocBundle(),
            new WexampleSymfonyLoaderBundle(),
            new WexampleSymfonyTranslationsBundle(),
            new WexampleSymfonyApiBundle(),
            new WexampleSymfonyRemoteBundle(),
            new WexampleSymfonyRemoteMarketBrokerBundle(),
            new WexampleSymfonyTradingBundle(),
        ];
    }

    protected function getConfigFiles(): array
    {
        return [__DIR__.'/config/config.yaml'];
    }
}
