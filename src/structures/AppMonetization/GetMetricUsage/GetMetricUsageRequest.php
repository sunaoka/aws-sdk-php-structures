<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetMetricUsage;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property string $userId
 * @property \Aws\Api\DateTimeResult $startedAt
 * @property \Aws\Api\DateTimeResult $endedAt
 * @property 'sandbox'|'live' $scope
 * @property int<1, 25>|null $maxResults
 * @property string|null $nextToken
 */
class GetMetricUsageRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     userId: string,
     *     startedAt: \Aws\Api\DateTimeResult,
     *     endedAt: \Aws\Api\DateTimeResult,
     *     scope: 'sandbox'|'live',
     *     maxResults?: int<1, 25>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
