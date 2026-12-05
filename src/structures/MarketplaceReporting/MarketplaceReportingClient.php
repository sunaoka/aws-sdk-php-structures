<?php

namespace Sunaoka\Aws\Structures\MarketplaceReporting;

class MarketplaceReportingClient extends \Aws\MarketplaceReporting\MarketplaceReportingClient
{
    use CreateDataSubscription\CreateDataSubscriptionTrait;
    use DeleteDataSubscription\DeleteDataSubscriptionTrait;
    use GetBuyerDashboard\GetBuyerDashboardTrait;
    use GetDataSubscription\GetDataSubscriptionTrait;
    use ListDataSubscriptions\ListDataSubscriptionsTrait;
    use ListTagsForResource\ListTagsForResourceTrait;
    use TagResource\TagResourceTrait;
    use UntagResource\UntagResourceTrait;
}
