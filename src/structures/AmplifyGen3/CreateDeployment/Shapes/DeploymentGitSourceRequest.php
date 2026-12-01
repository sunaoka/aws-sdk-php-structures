<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateDeployment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $GitRef
 */
class DeploymentGitSourceRequest extends Shape
{
    /**
     * @param array{GitRef: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
