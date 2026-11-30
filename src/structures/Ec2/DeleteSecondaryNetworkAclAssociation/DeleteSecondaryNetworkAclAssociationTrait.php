<?php

namespace Sunaoka\Aws\Structures\Ec2\DeleteSecondaryNetworkAclAssociation;

trait DeleteSecondaryNetworkAclAssociationTrait
{
    /**
     * @param DeleteSecondaryNetworkAclAssociationRequest $args
     * @return DeleteSecondaryNetworkAclAssociationResponse
     */
    public function deleteSecondaryNetworkAclAssociation(DeleteSecondaryNetworkAclAssociationRequest $args)
    {
        $result = parent::deleteSecondaryNetworkAclAssociation($args->toArray());
        return new DeleteSecondaryNetworkAclAssociationResponse($result->toArray());
    }
}
