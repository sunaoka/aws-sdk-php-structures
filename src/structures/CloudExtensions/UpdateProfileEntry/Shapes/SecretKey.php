<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\UpdateProfileEntry\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $literal
 * @property string|null $reference
 */
class SecretKey extends Shape
{
    /**
     * @param array{
     *     literal?: string|null,
     *     reference?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
