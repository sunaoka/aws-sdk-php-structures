<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetSubscription;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property string $userId
 * @property 'sandbox'|'live' $scope
 */
class GetSubscriptionRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     userId: string,
     *     scope: 'sandbox'|'live'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
