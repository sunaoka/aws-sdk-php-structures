<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\ListAnomalies\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $dimension
 * @property string|null $name
 * @property double|null $share
 */
class TopContributor extends Shape
{
    /**
     * @param array{
     *     dimension?: string|null,
     *     name?: string|null,
     *     share?: double|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
