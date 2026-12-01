<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Auth
 * @property DatabaseConfig|null $Database
 * @property DatabaseLogConfig|null $DatabaseLogConfig
 */
class EnvironmentBackend extends Shape
{
    /**
     * @param array{
     *     Auth?: string|null,
     *     Database?: DatabaseConfig|null,
     *     DatabaseLogConfig?: DatabaseLogConfig|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
