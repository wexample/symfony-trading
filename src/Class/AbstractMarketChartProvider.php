<?php

namespace Wexample\SymfonyTrading\Class;

use Symfony\Component\HttpFoundation\Request;
use Wexample\SymfonyTrading\Api\Controller\AbstractMarketChartController;
use Wexample\SymfonyTrading\Interface\MarketChartProviderInterface;

/** A market chart of candles alone: no trade marked, no series drawn along. */
abstract class AbstractMarketChartProvider implements MarketChartProviderInterface
{
    public function getTradeMarkers(Request $request): iterable
    {
        return [];
    }

    public function getTimeSeriesPoints(Request $request): iterable
    {
        return [];
    }

    /**
     * The moment the page asked ends before (`to`, an ISO date, excluded): a
     * chart scrolled back past its first candle asking for the ones before;
     * null for the last page, up to now.
     */
    protected static function before(Request $request): ?\DateTimeImmutable
    {
        $to = (string) $request->query->get(AbstractMarketChartController::QUERY_OPTION_TO, '');
        if ('' === $to) {
            return null;
        }

        try {
            return new \DateTimeImmutable($to);
        } catch (\Exception) {
            return null;
        }
    }
}
