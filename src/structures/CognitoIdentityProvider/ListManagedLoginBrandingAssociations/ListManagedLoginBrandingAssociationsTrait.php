<?php

namespace Sunaoka\Aws\Structures\CognitoIdentityProvider\ListManagedLoginBrandingAssociations;

trait ListManagedLoginBrandingAssociationsTrait
{
    /**
     * @param ListManagedLoginBrandingAssociationsRequest $args
     * @return ListManagedLoginBrandingAssociationsResponse
     */
    public function listManagedLoginBrandingAssociations(ListManagedLoginBrandingAssociationsRequest $args)
    {
        $result = parent::listManagedLoginBrandingAssociations($args->toArray());
        return new ListManagedLoginBrandingAssociationsResponse($result->toArray());
    }
}
