<?php

namespace Wexample\SymfonyTrading\Api\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Validator\Constraints\Type;
use Wexample\SymfonyApi\Api\Attribute\QueryOption\CustomQueryOption;
use Wexample\SymfonyApi\Api\Attribute\QueryOption\LengthQueryOption;
use Wexample\SymfonyApi\Api\Attribute\QueryOption\PageQueryOption;
use Wexample\SymfonyApi\Api\Attribute\QueryOption\SearchQueryOption;
use Wexample\SymfonyApi\Api\Attribute\QueryOption\SortQueryOption;
use Wexample\SymfonyApi\Api\Class\ApiResponse;
use Wexample\SymfonyApi\Api\Controller\AbstractApiController;
use Wexample\SymfonyHelpers\Controller\AbstractController;
use Wexample\SymfonyHelpers\Helper\RoleHelper;
use Wexample\SymfonyHelpers\Helper\VariableHelper;
use Wexample\SymfonyTrading\Api\Normalizer\Entity\Market\DefaultMarketNormalizer;
use Wexample\SymfonyTrading\Repository\MarketRepository;

/**
 * The markets of the catalog (`MarketCatalog`), paged as a table of them
 * reads them: searched by their symbol and assets, narrowed to brokers, kinds,
 * asset classes — `none` for those the application has not classed — and
 * whether they are still listed — a filter of several values joined by
 * commas —, sorted.
 */
#[Route(path: '_api/market/', name: 'api_market_')]
#[IsGranted(RoleHelper::ROLE_USER)]
class MarketController extends AbstractApiController
{
    final public const string ROUTE_LIST = 'list';

    /** What `assetClass` narrows to for the markets not classed yet. */
    final public const string ASSET_CLASS_NONE = 'none';

    #[Route(path: self::ROUTE_LIST, name: self::ROUTE_LIST, methods: AbstractController::ROUTE_OPTIONS_METHOD_ONLY_GET, options: AbstractController::ROUTE_OPTIONS_ONLY_EXPOSE)]
    #[PageQueryOption]
    #[LengthQueryOption]
    #[SearchQueryOption]
    #[SortQueryOption(allowed: ['symbol', 'broker', 'kind', 'assetClass', 'exchange', 'baseAsset', 'quoteAsset', 'maxLeverage', 'listed', 'dateUpdated'], default: 'symbol', tieBreaker: 'id', emptyLast: true)]
    #[CustomQueryOption(key: 'broker', constraint: new Type(type: VariableHelper::VARIABLE_TYPE_STRING))]
    #[CustomQueryOption(key: 'kind', constraint: new Type(type: VariableHelper::VARIABLE_TYPE_STRING))]
    #[CustomQueryOption(key: 'assetClass', constraint: new Type(type: VariableHelper::VARIABLE_TYPE_STRING))]
    #[CustomQueryOption(key: 'listed', constraint: new Type(type: VariableHelper::VARIABLE_TYPE_STRING))]
    public function list(
        Request $request,
        MarketRepository $marketRepository,
        DefaultMarketNormalizer $normalizer,
    ): ApiResponse {
        $builder = $marketRepository->createQueryBuilder('market');

        // A word of the symbol or of either asset: « btc » finds BTC-USDT-SWAP and ETH/BTC alike.
        if ($search = trim((string) self::getQueryOptionValue($request, VariableHelper::SEARCH, ''))) {
            $builder
                ->andWhere('LOWER(market.symbol) LIKE :search OR LOWER(market.baseAsset) LIKE :search OR LOWER(market.quoteAsset) LIKE :search')
                ->setParameter('search', '%'.mb_strtolower($search).'%');
        }

        foreach (['broker', 'kind'] as $field) {
            if ($values = array_values(array_filter(explode(',', (string) $request->query->get($field, ''))))) {
                $builder->andWhere("market.$field IN (:$field)")->setParameter($field, $values);
            }
        }

        $classes = array_values(array_filter(explode(',', (string) $request->query->get('assetClass', ''))));
        if ([] !== $classes) {
            $known = array_values(array_diff($classes, [self::ASSET_CLASS_NONE]));
            $builder->andWhere(implode(' OR ', array_filter([
                [] !== $known ? 'market.assetClass IN (:assetClass)' : null,
                in_array(self::ASSET_CLASS_NONE, $classes, true) ? 'market.assetClass IS NULL' : null,
            ])));
            if ([] !== $known) {
                $builder->setParameter('assetClass', $known);
            }
        }

        // Listed, no longer, or both: the two ticked is no narrowing.
        $listed = array_values(array_intersect(['1', '0'], explode(',', (string) $request->query->get('listed', ''))));
        if (1 === count($listed)) {
            $builder->andWhere('market.listed = :listed')->setParameter('listed', '1' === $listed[0]);
        }

        return self::apiResponseQueryPage(
            $request,
            $builder,
            static fn (array $markets): array => $normalizer->normalizeCollection($markets)
        );
    }
}
