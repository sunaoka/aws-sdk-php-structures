<?php

namespace Sunaoka\Aws\Structures\Assurance\AssignPermissionSet\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ENVIRONMENT'|'PROJECT' $type
 * @property string $id
 */
class AssignmentScope extends Shape
{
    /**
     * @param array{
     *     type: 'ENVIRONMENT'|'PROJECT',
     *     id: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
