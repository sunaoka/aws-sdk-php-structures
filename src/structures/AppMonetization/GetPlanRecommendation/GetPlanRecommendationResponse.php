<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation;

use Sunaoka\Aws\Structures\Response;

/**
 * @property 'FLAT'|'TIERED'|'PER_USE'|'PER_USE_SPLIT' $pricingModel
 * @property Shapes\Price|null $recommendedPrice
 * @property Shapes\PriceRange|null $recommendedPriceRange
 * @property list<Shapes\UnitPrice>|null $unitPrices
 * @property list<Shapes\RecommendedPlan> $plans
 * @property list<Shapes\RecommendedCreditPack> $creditPacks
 * @property 'HEALTHY'|'THIN_MARGIN'|'NOT_MONETIZABLE'|'COST_ONLY'|'COST_NOT_CHECKED' $verdict
 * @property 'HIGH'|'MEDIUM'|'LOW' $confidence
 * @property string $confidenceReason
 * @property string $basis
 * @property Shapes\CostOutcome $costs
 * @property Shapes\AlternativesOutcome $alternatives
 * @property Shapes\PlanOptionsOutcome $planOptions
 * @property Shapes\PricingAnalysis $analysis
 * @property string $recommendationVersion
 * @property string $summary
 * @property string $details
 */
class GetPlanRecommendationResponse extends Response
{
}
