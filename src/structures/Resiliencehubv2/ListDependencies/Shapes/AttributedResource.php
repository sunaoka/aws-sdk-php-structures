<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\ListDependencies\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $identifier
 * @property string $resourceType
 * @property string $awsRegion
 * @property string|null $name
 * @property int $queryCount
 */
class AttributedResource extends Shape
{
    /**
     * @param array{
     *     identifier: string,
     *     resourceType: string,
     *     awsRegion: string,
     *     name?: string|null,
     *     queryCount: int
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
