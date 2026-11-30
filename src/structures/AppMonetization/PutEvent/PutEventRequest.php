<?php

namespace Sunaoka\Aws\Structures\AppMonetization\PutEvent;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property string|null $clientToken
 * @property string $userId
 * @property string $eventType
 * @property string $quantity
 * @property \Aws\Api\DateTimeResult $timestamp
 * @property array<string, string>|null $properties
 * @property 'sandbox'|'live' $scope
 */
class PutEventRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     clientToken?: string|null,
     *     userId: string,
     *     eventType: string,
     *     quantity: string,
     *     timestamp: \Aws\Api\DateTimeResult,
     *     properties?: array<string, string>|null,
     *     scope: 'sandbox'|'live'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
