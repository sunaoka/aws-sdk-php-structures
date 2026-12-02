<?php

namespace Sunaoka\Aws\Structures\Assurance\BatchGetComment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $environment
 * @property string $project
 * @property string $framework
 * @property string $frameworkVersion
 * @property string $controlId
 * @property string|null $taskId
 * @property string $commentId
 * @property string $content
 * @property string|null $addedBy
 * @property \Aws\Api\DateTimeResult|null $createdAt
 * @property \Aws\Api\DateTimeResult|null $updatedAt
 */
class Comment extends Shape
{
    /**
     * @param array{
     *     environment: string,
     *     project: string,
     *     framework: string,
     *     frameworkVersion: string,
     *     controlId: string,
     *     taskId?: string|null,
     *     commentId: string,
     *     content: string,
     *     addedBy?: string|null,
     *     createdAt?: \Aws\Api\DateTimeResult|null,
     *     updatedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
