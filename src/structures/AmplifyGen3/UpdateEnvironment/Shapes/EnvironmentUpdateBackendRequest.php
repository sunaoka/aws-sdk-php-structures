<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Auth
 * @property DatabaseConfigRequest|null $Database
 * @property DatabaseLogConfigRequest|null $DatabaseLogConfig
 */
class EnvironmentUpdateBackendRequest extends Shape
{
    /**
     * @param array{
     *     Auth?: string|null,
     *     Database?: DatabaseConfigRequest|null,
     *     DatabaseLogConfig?: DatabaseLogConfigRequest|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
