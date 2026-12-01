<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListEnvironments\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property DatabaseLogConfig|null $DatabaseLogConfig
 */
class EnvironmentBackendSummary extends Shape
{
    /**
     * @param array{DatabaseLogConfig?: DatabaseLogConfig|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
