<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateDomainAssociation;

trait UpdateDomainAssociationTrait
{
    /**
     * @param UpdateDomainAssociationRequest $args
     * @return UpdateDomainAssociationResponse
     */
    public function updateDomainAssociation(UpdateDomainAssociationRequest $args)
    {
        $result = parent::updateDomainAssociation($args->toArray());
        return new UpdateDomainAssociationResponse($result->toArray());
    }
}
