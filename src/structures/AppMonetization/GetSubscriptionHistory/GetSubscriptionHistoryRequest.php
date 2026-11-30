<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetSubscriptionHistory;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property string $userId
 * @property \Aws\Api\DateTimeResult|null $effectiveAfter
 * @property \Aws\Api\DateTimeResult|null $effectiveBefore
 * @property int<1, 100>|null $maxResults
 * @property string|null $nextToken
 * @property 'sandbox'|'live' $scope
 */
class GetSubscriptionHistoryRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     userId: string,
     *     effectiveAfter?: \Aws\Api\DateTimeResult|null,
     *     effectiveBefore?: \Aws\Api\DateTimeResult|null,
     *     maxResults?: int<1, 100>|null,
     *     nextToken?: string|null,
     *     scope: 'sandbox'|'live'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
