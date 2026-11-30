<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\UpdateProfileEntry\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property array<string, list<string>> $services
 */
class AwsServiceCapability extends Shape
{
    /**
     * @param array{services: array<string, list<string>>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
