<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\ListSupportedModels\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $ModelId
 * @property string $Name
 */
class ModelSummary extends Shape
{
    /**
     * @param array{
     *     ModelId: string,
     *     Name: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
