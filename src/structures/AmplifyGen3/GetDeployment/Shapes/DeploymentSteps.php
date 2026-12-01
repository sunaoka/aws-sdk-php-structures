<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetDeployment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property BuildStep|null $Build
 * @property MigrationStep|null $Migration
 * @property DeployStep|null $Deploy
 */
class DeploymentSteps extends Shape
{
    /**
     * @param array{
     *     Build?: BuildStep|null,
     *     Migration?: MigrationStep|null,
     *     Deploy?: DeployStep|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
