<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\GetExtension\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int|null $default
 * @property int|null $min
 * @property int|null $max
 */
class IntegerSetting extends Shape
{
    /**
     * @param array{
     *     default?: int|null,
     *     min?: int|null,
     *     max?: int|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
