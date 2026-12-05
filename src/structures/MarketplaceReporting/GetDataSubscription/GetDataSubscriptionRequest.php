<?php

namespace Sunaoka\Aws\Structures\MarketplaceReporting\GetDataSubscription;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $dataSubscriptionIdentifier
 */
class GetDataSubscriptionRequest extends Request
{
    /**
     * @param array{dataSubscriptionIdentifier: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
