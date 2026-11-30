<?php

namespace Sunaoka\Aws\Structures\AppMonetization\CancelSubscription;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property string $userId
 * @property \Aws\Api\DateTimeResult $effectiveAt
 * @property 'sandbox'|'live' $scope
 */
class CancelSubscriptionRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     userId: string,
     *     effectiveAt: \Aws\Api\DateTimeResult,
     *     scope: 'sandbox'|'live'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
