<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\DeleteRoleAssociation;

trait DeleteRoleAssociationTrait
{
    /**
     * @param DeleteRoleAssociationRequest $args
     * @return DeleteRoleAssociationResponse
     */
    public function deleteRoleAssociation(DeleteRoleAssociationRequest $args)
    {
        $result = parent::deleteRoleAssociation($args->toArray());
        return new DeleteRoleAssociationResponse($result->toArray());
    }
}
