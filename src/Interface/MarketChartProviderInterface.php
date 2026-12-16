<?php

namespace Wexample\SymfonyTrading\Interface;

use Symfony\Component\HttpFoundation\Request;
use Wexample\SymfonyTrading\Entity\Candle;
use Wexample\SymfonyTrading\Entity\ChartSegment;
use Wexample\SymfonyTrading\Entity\ChartZone;
use Wexample\SymfonyTrading\Entity\TimeSeriesPoint;
use Wexample\SymfonyTrading\Entity\TradeMarker;

/**
 * What an application implements to serve a market chart: a name, and for a
 * request its layers — the candles of a market, the trades marked on them,
 * the series drawn along (an equity, an indicator), the zones drawn over
 * them (a gap, a block), the segments (a trend line). Autoconfigured: implementing it is enough for
 * `GET /_api/candle/list?chart=<name>`, and its siblings `trade-marker`,
 * `time-series-point`, `chart-zone` and `chart-segment`, to answer.
 *
 * The request carries `scope` — what the chart is about, by its id: a
 * backtest, a market —, `timeframe` when the chart lets one choose the width
 * of its candles, and `from` / `to` when it asks for a period. A chart
 * scrolled back to its first candle asks for the page before it with `to`
 * alone, that candle's time (`AbstractMarketChartProvider::before()`): as
 * many candles as it shows at first, opened before then, and what is marked
 * and drawn along them — none, once there is no older candle.
 * Its series, its zones and its segments are asked with the indicators the reader added
 * to the chart (`indicators`, `AbstractMarketChartProvider::indicators()`):
 * a provider computing indicators draws them along its own series, or over
 * the candles as zones and segments.
 * The provider checks the scope as it checks any access, and ignores what
 * it has no use for. `AbstractMarketChartProvider` answers no marker, no
 * series, no zone and no segment, for a chart of candles alone.
 */
interface MarketChartProviderInterface
{
    public const string TAG = 'wexample_symfony_trading.market_chart_provider';

    public static function getChartName(): string;

    /**
     * @return iterable<Candle> in time order
     */
    public function getCandles(Request $request): iterable;

    /**
     * @return iterable<TradeMarker>
     */
    public function getTradeMarkers(Request $request): iterable;

    /**
     * @return iterable<TimeSeriesPoint>
     */
    public function getTimeSeriesPoints(Request $request): iterable;

    /**
     * @return iterable<ChartZone>
     */
    public function getChartZones(Request $request): iterable;

    /**
     * @return iterable<ChartSegment>
     */
    public function getChartSegments(Request $request): iterable;
}
