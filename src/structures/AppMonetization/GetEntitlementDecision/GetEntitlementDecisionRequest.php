<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetEntitlementDecision;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property string $userId
 * @property string $eventType
 * @property 'sandbox'|'live' $scope
 * @property string $quantity
 * @property array<string, string>|null $properties
 */
class GetEntitlementDecisionRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     userId: string,
     *     eventType: string,
     *     scope: 'sandbox'|'live',
     *     quantity: string,
     *     properties?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
