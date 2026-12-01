<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetDeployment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $MigrationsDirectory
 * @property string|null $Auth
 * @property DatabaseConfig|null $Database
 */
class DeploymentBackend extends Shape
{
    /**
     * @param array{
     *     MigrationsDirectory?: string|null,
     *     Auth?: string|null,
     *     Database?: DatabaseConfig|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
