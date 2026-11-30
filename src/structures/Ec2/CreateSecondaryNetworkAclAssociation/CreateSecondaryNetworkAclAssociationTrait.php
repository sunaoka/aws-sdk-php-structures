<?php

namespace Sunaoka\Aws\Structures\Ec2\CreateSecondaryNetworkAclAssociation;

trait CreateSecondaryNetworkAclAssociationTrait
{
    /**
     * @param CreateSecondaryNetworkAclAssociationRequest $args
     * @return CreateSecondaryNetworkAclAssociationResponse
     */
    public function createSecondaryNetworkAclAssociation(CreateSecondaryNetworkAclAssociationRequest $args)
    {
        $result = parent::createSecondaryNetworkAclAssociation($args->toArray());
        return new CreateSecondaryNetworkAclAssociationResponse($result->toArray());
    }
}
