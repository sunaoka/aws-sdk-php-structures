<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAnalytics\GetDataSubscription;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $catalog
 * @property string $dataSubscriptionIdentifier
 */
class GetDataSubscriptionRequest extends Request
{
    /**
     * @param array{
     *     catalog: string,
     *     dataSubscriptionIdentifier: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
