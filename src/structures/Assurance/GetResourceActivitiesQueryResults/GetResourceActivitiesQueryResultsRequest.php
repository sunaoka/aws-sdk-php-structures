<?php

namespace Sunaoka\Aws\Structures\Assurance\GetResourceActivitiesQueryResults;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $project
 * @property string $queryId
 * @property string|null $nextToken
 * @property int<1, 1000>|null $maxResults
 */
class GetResourceActivitiesQueryResultsRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     project: string,
     *     queryId: string,
     *     nextToken?: string|null,
     *     maxResults?: int<1, 1000>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
