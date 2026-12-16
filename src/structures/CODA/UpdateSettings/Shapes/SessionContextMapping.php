<?php

namespace Sunaoka\Aws\Structures\CODA\UpdateSettings\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $OperatorEntity
 * @property string|null $OperatorDepartment
 * @property string|null $OperatorTeam
 * @property string $Operator
 */
class SessionContextMapping extends Shape
{
    /**
     * @param array{
     *     OperatorEntity: string,
     *     OperatorDepartment?: string|null,
     *     OperatorTeam?: string|null,
     *     Operator: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
