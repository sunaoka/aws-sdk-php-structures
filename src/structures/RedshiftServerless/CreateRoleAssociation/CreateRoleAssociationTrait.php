<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\CreateRoleAssociation;

trait CreateRoleAssociationTrait
{
    /**
     * @param CreateRoleAssociationRequest $args
     * @return CreateRoleAssociationResponse
     */
    public function createRoleAssociation(CreateRoleAssociationRequest $args)
    {
        $result = parent::createRoleAssociation($args->toArray());
        return new CreateRoleAssociationResponse($result->toArray());
    }
}
