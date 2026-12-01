<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateApp\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $ExecutionRoleArn
 * @property 'SCOPED'|'FULL'|null $PermissionMode
 */
class EnvironmentPermissionsConfigRequest extends Shape
{
    /**
     * @param array{
     *     ExecutionRoleArn: string,
     *     PermissionMode?: 'SCOPED'|'FULL'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
