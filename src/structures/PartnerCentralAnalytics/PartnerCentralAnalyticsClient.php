<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAnalytics;

class PartnerCentralAnalyticsClient extends \Aws\PartnerCentralAnalytics\PartnerCentralAnalyticsClient
{
    use CreateDataSubscription\CreateDataSubscriptionTrait;
    use DeleteDataSubscription\DeleteDataSubscriptionTrait;
    use GetDataSubscription\GetDataSubscriptionTrait;
    use ListDataSubscriptions\ListDataSubscriptionsTrait;
    use ListTagsForResource\ListTagsForResourceTrait;
    use TagResource\TagResourceTrait;
    use UntagResource\UntagResourceTrait;
}
