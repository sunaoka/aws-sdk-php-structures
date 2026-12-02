<?php

namespace Sunaoka\Aws\Structures\Assurance\ListDiscoveredResources;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string|null $project
 * @property string|null $accountId
 * @property int<1, 1000>|null $maxResults
 * @property string|null $nextToken
 */
class ListDiscoveredResourcesRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     project?: string|null,
     *     accountId?: string|null,
     *     maxResults?: int<1, 1000>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
