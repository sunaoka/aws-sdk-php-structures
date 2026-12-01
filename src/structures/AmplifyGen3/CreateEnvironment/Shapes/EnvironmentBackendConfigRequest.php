<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Auth
 * @property DatabaseConfigRequest|null $Database
 */
class EnvironmentBackendConfigRequest extends Shape
{
    /**
     * @param array{
     *     Auth?: string|null,
     *     Database?: DatabaseConfigRequest|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
