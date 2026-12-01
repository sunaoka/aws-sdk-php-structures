<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListEnvironments\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property EnvironmentGitSource|null $GitSource
 */
class EnvironmentSourceConfig extends Shape
{
    /**
     * @param array{GitSource?: EnvironmentGitSource|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
