<?php

namespace Sunaoka\Aws\Structures\CognitoIdentityProvider\AssociateManagedLoginBranding;

trait AssociateManagedLoginBrandingTrait
{
    /**
     * @param AssociateManagedLoginBrandingRequest $args
     * @return AssociateManagedLoginBrandingResponse
     */
    public function associateManagedLoginBranding(AssociateManagedLoginBrandingRequest $args)
    {
        $result = parent::associateManagedLoginBranding($args->toArray());
        return new AssociateManagedLoginBrandingResponse($result->toArray());
    }
}
