<?php

namespace Sunaoka\Aws\Structures\CognitoIdentityProvider\ListManagedLoginBrandings;

trait ListManagedLoginBrandingsTrait
{
    /**
     * @param ListManagedLoginBrandingsRequest $args
     * @return ListManagedLoginBrandingsResponse
     */
    public function listManagedLoginBrandings(ListManagedLoginBrandingsRequest $args)
    {
        $result = parent::listManagedLoginBrandings($args->toArray());
        return new ListManagedLoginBrandingsResponse($result->toArray());
    }
}
