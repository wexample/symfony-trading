## What this package holds

The data side of trading: the markets of the brokers (`Market`, kept by `MarketCatalog`), and the market charts: a market chart is three lists of entities with no table — its `Candle`s, its `TradeMarker`s and its `TimeSeriesPoint`s —, each served by its own list endpoint. Drawing them is `symfony-trading-ds`.

As `ChartPoint` in `symfony-charts`, these entities are computed when asked for, from whatever the application stores (`symfony-api`, `usage/non-persisted-entities`), and travel the road every list travels: normalizer, dto, generated `.ts` entity and repository, which the market chart reads.

## The three layers

| Entity | Fields | Drawn as |
|---|---|---|
| `Candle` | `time` (seconds, UTC: when the bar opened), `open`, `high`, `low`, `close`, `volume` | the candles |
| `TradeMarker` | `time`, `side` (`buy`, `sell` — `TradeSide`), `price`, `pnl`, `label`, `trade` | an annotation on its candle; one closing a trade carries its `pnl`, which colours it; the two orders of one trade share its `trade`, and the trade is drawn between them — a ground from the entry to the exit, in the colour of what it made |
| `TimeSeriesPoint` | `series`, `seriesLabel`, `time`, `value`, `pane`, `color` | a line per series: `pane` 0 over the candles (an indicator), 1 and beyond in a pane beneath (an equity) |

Each id is `Uuid::v5` of what the entity stands for — the chart and the time, plus the side and the price for a marker, plus the series for a point: the same entity asked twice is the same, reconciled in place by the front.

## Serving a market chart

Implement `MarketChartProviderInterface` in the application; it is autoconfigured, nothing to declare. `AbstractMarketChartProvider` answers no marker and no series, for a chart of candles alone:

```php
final readonly class TrialMarketChartProvider implements MarketChartProviderInterface
{
    public static function getChartName(): string
    {
        return 'trial-market';
    }

    public function getCandles(Request $request): iterable { /* … */ }

    public function getTradeMarkers(Request $request): iterable { /* … */ }

    public function getTimeSeriesPoints(Request $request): iterable { /* … */ }
}
```

`GET /_api/candle/list?chart=trial-market&scope=<id>`, `/_api/trade-marker/list`, `/_api/time-series-point/list`, `/_api/chart-zone/list` and `/_api/chart-segment/list` then answer with the standard entity collection. An unknown chart name is a 404. The query holds `chart`, `scope` — what the chart is about, by its id, which the provider checks as it checks any access —, `timeframe` — the width of the candles, for a chart offering several — and `from` / `to` (ISO dates, `to` excluded) for a provider that serves a period. The series are asked too with `indicators` — a JSON list of `{ id, type, parameters }`, the indicators the reader added to the chart —, which a provider computing indicators reads through `AbstractMarketChartProvider::indicators()` and draws along its own series, checking each setting as it reads it. Its zones — `ChartZone`: between `low` and `high`, from `from` to `to`, on to the last candle while `to` is null, its `label` and `color`, those of one kind sharing their `series` — are asked with the same `indicators` (`getChartZones()`): what an indicator finds as zones rather than lines, a gap the price left, a block it turned from. Its segments — `ChartSegment`: a straight line from `start` at `from` to `end` at `to`, its `label` written at its end and its `color`, those of one kind sharing their `series` — likewise (`getChartSegments()`): a trend line under the lows, another above the highs.

## The markets of the brokers

`Market` is a market a broker lists, kept in a table (`market`) as it lists it — its symbol the broker's own (`BTC`, `xyz:GOLD`, `BTC-USDT-SWAP`), its assets as words (`GOLD` is no currency: none of symfony-money's `Currency`), its kind (`MarketKind` of `symfony-remote-market-broker`), its smallest order, its highest leverage; one the broker drops stays, `listed` false. `MarketCatalog::sync()` reads them from every broker the application names — `MarketCatalogSourceInterface::getCatalogBrokers()`, a client by broker, the application's to implement from the accounts it holds — whose client reads its markets (`MarketListReaderInterface`); a broker out of reach is said and passed. `trading:market:sync` runs it; the application schedules it. `MarketRepository::byKeys()` finds the markets a list of positions or orders names, by `Market::keyOf(broker, symbol)`.

`GET /_api/market/list` serves them to a table: `page`, `length`, `search` (a word of the symbol or of either asset), `sort` (`symbol`, `broker`, `kind`, `baseAsset`, `quoteAsset`, `maxLeverage`, `listed`, `dateUpdated`), and the filters `broker`, `kind`, `listed` (`1`, `0`), several values joined by commas. Signed-in users only. `symfony-trading-ds`'s `market-table` reads it.

## Many bars

A chart draws a few thousand candles well; a span of 1 h bars over years is ten times that. `CandleHelper::aggregate($candles, $max)` merges consecutive candles into at most `$max`, as a wider timeframe would show them. Markers and series points must then stand on a candle drawn: `CandleHelper::candleTimeOf($times, $time)` gives the time of the candle a moment falls in.

## How sure a Sharpe is

Picked as the best among many, a Sharpe ratio reads higher than its strategy deserves: chance alone gives the best of a hundred trials a fine one. `SharpeHelper::deflated($sharpe, $count, $skewness, $kurtosis, $sharpes)` gives the probability, 0 to 1, that the true Sharpe exceeds what chance would give the best of `$sharpes`, the trials it was picked among, itself included (Bailey & López de Prado, 2014). The ratios are per bar, not annualized; `$count` is how many returns measured it, `$skewness` and `$kurtosis` (3 for a normal law) how far they stray from one. `SharpeHelper::probabilistic()` measures against a benchmark given, `expectedMaximum()` gives that benchmark, `normalCdf()` and `normalQuantile()` the normal law both ways.

## Front artifacts

`assets/Entity/*.ts`, `assets/Repository/*.ts` and `assets/Common/generated*.ts` are generated, never edited: after a change to an entity, regenerate them from an app as `symfony-api`'s `usage/entity-export-pipeline` says, pointing the paths at this package, and delete the foreign `.yml` the pseudocode command adds before the json export. An app adds `generatedRepositories` and `generatedEntitySchemas` to its api client.
