<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\ListDependencies\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property \Aws\Api\DateTimeResult $timestamp
 * @property int $queryCount
 * @property int|null $attributedResourceCount
 */
class QueryDataPoint extends Shape
{
    /**
     * @param array{
     *     timestamp: \Aws\Api\DateTimeResult,
     *     queryCount: int,
     *     attributedResourceCount?: int|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
