<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListEnvironments\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property AccessLogConfig|null $AccessLogConfig
 */
class EnvironmentWebConfigSummary extends Shape
{
    /**
     * @param array{AccessLogConfig?: AccessLogConfig|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
