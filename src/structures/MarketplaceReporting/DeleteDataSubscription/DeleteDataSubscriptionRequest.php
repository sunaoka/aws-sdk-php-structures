<?php

namespace Sunaoka\Aws\Structures\MarketplaceReporting\DeleteDataSubscription;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $dataSubscriptionIdentifier
 */
class DeleteDataSubscriptionRequest extends Request
{
    /**
     * @param array{dataSubscriptionIdentifier: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
