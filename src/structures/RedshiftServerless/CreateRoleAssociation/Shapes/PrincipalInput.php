<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\CreateRoleAssociation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property IamPrincipalInput|null $iam
 */
class PrincipalInput extends Shape
{
    /**
     * @param array{iam?: IamPrincipalInput|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
