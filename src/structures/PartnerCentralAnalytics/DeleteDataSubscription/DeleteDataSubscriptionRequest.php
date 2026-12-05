<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAnalytics\DeleteDataSubscription;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $catalog
 * @property string $dataSubscriptionIdentifier
 */
class DeleteDataSubscriptionRequest extends Request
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
