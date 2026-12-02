<?php

namespace Sunaoka\Aws\Structures\Assurance\ListComments\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $environment
 * @property string $project
 * @property string $framework
 * @property string $frameworkVersion
 * @property string $controlId
 * @property string|null $taskId
 * @property string $commentId
 */
class CommentSummary extends Shape
{
    /**
     * @param array{
     *     environment: string,
     *     project: string,
     *     framework: string,
     *     frameworkVersion: string,
     *     controlId: string,
     *     taskId?: string|null,
     *     commentId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
