<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\PutExperimentRunResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $version
 * @property string|null $endpoint
 */
class CustomTarget extends Shape
{
    /**
     * @param array{
     *     version?: string|null,
     *     endpoint?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
