<?php

namespace Sunaoka\Aws\Structures\AppMonetization\CreateSubscriptionCheckoutSession;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property string $userId
 * @property string|null $planId
 * @property string $returnUrl
 * @property string $refreshUrl
 * @property int<1, 86400>|null $sessionDurationSeconds
 * @property string|null $clientToken
 * @property 'sandbox'|'live' $scope
 */
class CreateSubscriptionCheckoutSessionRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     userId: string,
     *     planId?: string|null,
     *     returnUrl: string,
     *     refreshUrl: string,
     *     sessionDurationSeconds?: int<1, 86400>|null,
     *     clientToken?: string|null,
     *     scope: 'sandbox'|'live'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
