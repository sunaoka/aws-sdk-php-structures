<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\ListServiceScoreEvents;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $serviceArn
 * @property \Aws\Api\DateTimeResult|null $startTime
 * @property \Aws\Api\DateTimeResult|null $endTime
 * @property int<1, 100>|null $maxResults
 * @property string|null $nextToken
 */
class ListServiceScoreEventsRequest extends Request
{
    /**
     * @param array{
     *     serviceArn: string,
     *     startTime?: \Aws\Api\DateTimeResult|null,
     *     endTime?: \Aws\Api\DateTimeResult|null,
     *     maxResults?: int<1, 100>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
