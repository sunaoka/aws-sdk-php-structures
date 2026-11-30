<?php

namespace Sunaoka\Aws\Structures\AppMonetization;

class AppMonetizationClient extends \Aws\AppMonetization\AppMonetizationClient
{
    use ArchiveMetric\ArchiveMetricTrait;
    use ArchivePlan\ArchivePlanTrait;
    use CancelSubscription\CancelSubscriptionTrait;
    use CreateApp\CreateAppTrait;
    use CreateAppPaymentRegistration\CreateAppPaymentRegistrationTrait;
    use CreateBillingPortalSession\CreateBillingPortalSessionTrait;
    use CreateMetric\CreateMetricTrait;
    use CreateOneTimeCheckoutSession\CreateOneTimeCheckoutSessionTrait;
    use CreateOneTimePrice\CreateOneTimePriceTrait;
    use CreatePlan\CreatePlanTrait;
    use CreateSubscriptionCheckoutSession\CreateSubscriptionCheckoutSessionTrait;
    use DeleteApp\DeleteAppTrait;
    use DeleteOneTimePrice\DeleteOneTimePriceTrait;
    use DeleteThirdPartyCost\DeleteThirdPartyCostTrait;
    use GetApp\GetAppTrait;
    use GetAppInfraCostSummary\GetAppInfraCostSummaryTrait;
    use GetAppPaymentRegistration\GetAppPaymentRegistrationTrait;
    use GetAppRevenueSummary\GetAppRevenueSummaryTrait;
    use GetAppSubscriptionSummary\GetAppSubscriptionSummaryTrait;
    use GetAppUsageSummary\GetAppUsageSummaryTrait;
    use GetEntitlementDecision\GetEntitlementDecisionTrait;
    use GetMetric\GetMetricTrait;
    use GetMetricUsage\GetMetricUsageTrait;
    use GetOneTimePrice\GetOneTimePriceTrait;
    use GetPlan\GetPlanTrait;
    use GetPlanRecommendation\GetPlanRecommendationTrait;
    use GetSubscription\GetSubscriptionTrait;
    use GetSubscriptionHistory\GetSubscriptionHistoryTrait;
    use GetThirdPartyCost\GetThirdPartyCostTrait;
    use ListApps\ListAppsTrait;
    use ListMetrics\ListMetricsTrait;
    use ListOneTimePrices\ListOneTimePricesTrait;
    use ListPlans\ListPlansTrait;
    use ListSubscriptions\ListSubscriptionsTrait;
    use ListTagsForResource\ListTagsForResourceTrait;
    use ListThirdPartyCosts\ListThirdPartyCostsTrait;
    use PublishDraft\PublishDraftTrait;
    use PutAwsServiceEvent\PutAwsServiceEventTrait;
    use PutCustomCharges\PutCustomChargesTrait;
    use PutEvent\PutEventTrait;
    use PutThirdPartyCost\PutThirdPartyCostTrait;
    use TagResource\TagResourceTrait;
    use UntagResource\UntagResourceTrait;
    use UpdateApp\UpdateAppTrait;
    use UpdateAppPaymentRegistration\UpdateAppPaymentRegistrationTrait;
    use UpdateMetric\UpdateMetricTrait;
    use UpdateOneTimePrice\UpdateOneTimePriceTrait;
    use UpdatePlan\UpdatePlanTrait;
}
