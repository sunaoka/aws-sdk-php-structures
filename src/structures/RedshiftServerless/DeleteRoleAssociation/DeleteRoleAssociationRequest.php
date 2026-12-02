<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\DeleteRoleAssociation;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $targetArn
 * @property string $roleType
 * @property Shapes\PrincipalInput $principal
 */
class DeleteRoleAssociationRequest extends Request
{
    /**
     * @param array{
     *     targetArn: string,
     *     roleType: string,
     *     principal: Shapes\PrincipalInput
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
