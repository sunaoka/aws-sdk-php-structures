<?php

namespace Sunaoka\Aws\Structures\Continuum\CreateTargetDomain\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $token
 * @property string|null $routePath
 */
class TargetDomainHttpVerification extends Shape
{
    /**
     * @param array{
     *     token?: string|null,
     *     routePath?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
