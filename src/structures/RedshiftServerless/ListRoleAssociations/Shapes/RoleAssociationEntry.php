<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\ListRoleAssociations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $roleType
 * @property list<PrincipalOutput> $principals
 */
class RoleAssociationEntry extends Shape
{
    /**
     * @param array{
     *     roleType: string,
     *     principals: list<PrincipalOutput>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
