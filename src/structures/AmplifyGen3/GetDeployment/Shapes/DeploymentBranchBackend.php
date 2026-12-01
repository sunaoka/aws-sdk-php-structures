<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetDeployment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Url
 * @property string|null $PublishableKeyId
 */
class DeploymentBranchBackend extends Shape
{
    /**
     * @param array{
     *     Url?: string|null,
     *     PublishableKeyId?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
