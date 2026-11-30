<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\GetExtension\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property double|null $default
 * @property double|null $min
 * @property double|null $max
 */
class FloatSetting extends Shape
{
    /**
     * @param array{
     *     default?: double|null,
     *     min?: double|null,
     *     max?: double|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
