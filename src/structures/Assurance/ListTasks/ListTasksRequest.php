<?php

namespace Sunaoka\Aws\Structures\Assurance\ListTasks;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $project
 * @property list<Shapes\TaskFilter>|null $filters
 * @property int<1, 1000>|null $maxResults
 * @property string|null $nextToken
 */
class ListTasksRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     project: string,
     *     filters?: list<Shapes\TaskFilter>|null,
     *     maxResults?: int<1, 1000>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
