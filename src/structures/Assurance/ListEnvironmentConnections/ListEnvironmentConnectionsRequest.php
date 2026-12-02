<?php

namespace Sunaoka\Aws\Structures\Assurance\ListEnvironmentConnections;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property list<Shapes\ConnectionFilter>|null $filters
 * @property int<1, 1000>|null $maxResults
 * @property string|null $nextToken
 */
class ListEnvironmentConnectionsRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     filters?: list<Shapes\ConnectionFilter>|null,
     *     maxResults?: int<1, 1000>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
