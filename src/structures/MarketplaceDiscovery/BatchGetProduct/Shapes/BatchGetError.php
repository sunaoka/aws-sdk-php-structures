<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\BatchGetProduct\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $identifier
 * @property 'RESOURCE_NOT_FOUND'|'INTERNAL_SERVICE_ERROR' $code
 * @property string $message
 */
class BatchGetError extends Shape
{
    /**
     * @param array{
     *     identifier: string,
     *     code: 'RESOURCE_NOT_FOUND'|'INTERNAL_SERVICE_ERROR',
     *     message: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
