<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $appName
 * @property 'CONSUMER'|'PROSUMER'|'ENTERPRISE' $segment
 * @property 'INFRASTRUCTURE'|'DAILY_WORKFLOW'|'PERIODIC_WORKFLOW'|'POINT_UTILITY'|'CREATIVE'|'API_WRAPPER' $appType
 * @property 'PRODUCTIVITY'|'EXPERIENTIAL'|null $valueKind
 * @property list<Shapes\BillableAction> $actions
 * @property double|null $hourlyRate
 * @property double|null $valueShare
 * @property Shapes\FeatureScores|null $features
 * @property Shapes\CostInputs|null $costs
 * @property Shapes\AlternativeInputs|null $alternatives
 * @property Shapes\MarketInputs|null $market
 * @property Shapes\PlanOptions|null $planOptions
 * @property Shapes\RequestContext|null $context
 */
class GetPlanRecommendationRequest extends Request
{
    /**
     * @param array{
     *     appName?: string|null,
     *     segment: 'CONSUMER'|'PROSUMER'|'ENTERPRISE',
     *     appType: 'INFRASTRUCTURE'|'DAILY_WORKFLOW'|'PERIODIC_WORKFLOW'|'POINT_UTILITY'|'CREATIVE'|'API_WRAPPER',
     *     valueKind?: 'PRODUCTIVITY'|'EXPERIENTIAL'|null,
     *     actions: list<Shapes\BillableAction>,
     *     hourlyRate?: double|null,
     *     valueShare?: double|null,
     *     features?: Shapes\FeatureScores|null,
     *     costs?: Shapes\CostInputs|null,
     *     alternatives?: Shapes\AlternativeInputs|null,
     *     market?: Shapes\MarketInputs|null,
     *     planOptions?: Shapes\PlanOptions|null,
     *     context?: Shapes\RequestContext|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
