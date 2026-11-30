<?php

namespace Sunaoka\Aws\Structures\AppMonetization\PutAwsServiceEvent;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property string|null $clientToken
 * @property string $userId
 * @property string $service
 * @property string $operation
 * @property string|null $quantity
 * @property \Aws\Api\DateTimeResult $timestamp
 * @property string|null $awsRegion
 * @property array<string, string>|null $properties
 * @property 'sandbox'|'live' $scope
 */
class PutAwsServiceEventRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     clientToken?: string|null,
     *     userId: string,
     *     service: string,
     *     operation: string,
     *     quantity?: string|null,
     *     timestamp: \Aws\Api\DateTimeResult,
     *     awsRegion?: string|null,
     *     properties?: array<string, string>|null,
     *     scope: 'sandbox'|'live'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
