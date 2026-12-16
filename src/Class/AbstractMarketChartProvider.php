<?php

namespace Wexample\SymfonyTrading\Class;

use Symfony\Component\HttpFoundation\Request;
use Wexample\SymfonyTrading\Api\Controller\AbstractMarketChartController;
use Wexample\SymfonyTrading\Interface\MarketChartProviderInterface;

/** A market chart of candles alone: no trade marked, no series drawn along, no zone nor segment over them. */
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

    public function getChartZones(Request $request): iterable
    {
        return [];
    }

    public function getChartSegments(Request $request): iterable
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

    /**
     * The indicators the reader added to the chart (`indicators`, JSON): each
     * one they placed (`id`, theirs), of a kind the application offers
     * (`type`), set as they set it (`parameters`) — what its series are drawn
     * of, the provider checking each setting as it reads it. None when the
     * chart asks for none, or asks in a shape it cannot read; one the reader
     * hid for a while (`hidden`), left out.
     *
     * @return list<array{id: string, type: string, parameters: array<string, mixed>}>
     */
    protected static function indicators(Request $request): array
    {
        $asked = json_decode((string) $request->query->get(AbstractMarketChartController::QUERY_OPTION_INDICATORS, ''), true);
        if (! is_array($asked)) {
            return [];
        }

        $indicators = [];
        foreach ($asked as $one) {
            if (is_array($one) && is_string($one['id'] ?? null) && is_string($one['type'] ?? null) && true !== ($one['hidden'] ?? false)) {
                $indicators[] = ['id' => $one['id'], 'type' => $one['type'], 'parameters' => is_array($one['parameters'] ?? null) ? $one['parameters'] : []];
            }
        }

        return $indicators;
    }
}
