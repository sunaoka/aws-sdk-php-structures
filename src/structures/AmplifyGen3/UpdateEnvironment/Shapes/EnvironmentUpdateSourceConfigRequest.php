<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property EnvironmentGitSourceRequest|null $GitSource
 * @property NoSource|null $NoSource
 */
class EnvironmentUpdateSourceConfigRequest extends Shape
{
    /**
     * @param array{
     *     GitSource?: EnvironmentGitSourceRequest|null,
     *     NoSource?: NoSource|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
