<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\CreateRoleAssociation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $arn
 */
class IamPrincipalInput extends Shape
{
    /**
     * @param array{arn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
