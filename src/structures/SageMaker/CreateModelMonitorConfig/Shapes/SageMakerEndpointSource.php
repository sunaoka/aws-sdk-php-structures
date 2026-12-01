<?php

namespace Sunaoka\Aws\Structures\SageMaker\CreateModelMonitorConfig\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $EndpointName
 * @property string|null $VariantName
 */
class SageMakerEndpointSource extends Shape
{
    /**
     * @param array{
     *     EndpointName: string,
     *     VariantName?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
