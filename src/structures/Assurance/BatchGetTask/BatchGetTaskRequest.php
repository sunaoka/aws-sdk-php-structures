<?php

namespace Sunaoka\Aws\Structures\Assurance\BatchGetTask;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $project
 * @property list<Shapes\TaskKey> $keys
 */
class BatchGetTaskRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     project: string,
     *     keys: list<Shapes\TaskKey>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
