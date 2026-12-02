<?php

namespace Sunaoka\Aws\Structures\Assurance\BatchGetComment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $framework
 * @property string $frameworkVersion
 * @property string $controlId
 * @property string $commentId
 */
class CommentKey extends Shape
{
    /**
     * @param array{
     *     framework: string,
     *     frameworkVersion: string,
     *     controlId: string,
     *     commentId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
