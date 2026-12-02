<?php

namespace Sunaoka\Aws\Structures\Assurance\ListPermissionSets\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $permissionSetId
 * @property string $name
 * @property int<0, max> $permissionCount
 */
class PermissionSetSummary extends Shape
{
    /**
     * @param array{
     *     permissionSetId: string,
     *     name: string,
     *     permissionCount: int<0, max>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
