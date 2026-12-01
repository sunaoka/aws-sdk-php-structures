<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property EnvironmentGitSourceRequest|null $GitSource
 */
class EnvironmentSourceConfigRequest extends Shape
{
    /**
     * @param array{GitSource?: EnvironmentGitSourceRequest|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
