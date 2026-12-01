<?php

namespace Sunaoka\Aws\Structures\SageMaker\CreateModelMonitorConfig\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $ModelId
 * @property array<string, string>|null $RequestMetadata
 */
class BedrockModelSource extends Shape
{
    /**
     * @param array{
     *     ModelId: string,
     *     RequestMetadata?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
