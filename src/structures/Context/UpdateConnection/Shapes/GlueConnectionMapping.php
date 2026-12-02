<?php

namespace Sunaoka\Aws\Structures\Context\UpdateConnection\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<PathSegment> $path
 * @property string $glueConnectionArn
 */
class GlueConnectionMapping extends Shape
{
    /**
     * @param array{
     *     path: list<PathSegment>,
     *     glueConnectionArn: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
