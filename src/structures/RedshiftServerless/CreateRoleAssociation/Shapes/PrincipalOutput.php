<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\CreateRoleAssociation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property IamPrincipalOutput|null $iam
 */
class PrincipalOutput extends Shape
{
    /**
     * @param array{iam?: IamPrincipalOutput|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
