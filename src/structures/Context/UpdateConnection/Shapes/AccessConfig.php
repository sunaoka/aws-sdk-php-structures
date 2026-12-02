<?php

namespace Sunaoka\Aws\Structures\Context\UpdateConnection\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property IamRoleAccess|null $iamRole
 */
class AccessConfig extends Shape
{
    /**
     * @param array{iamRole?: IamRoleAccess|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
