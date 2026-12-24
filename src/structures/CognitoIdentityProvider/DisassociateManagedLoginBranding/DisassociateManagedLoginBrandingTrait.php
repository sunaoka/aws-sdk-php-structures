<?php

namespace Sunaoka\Aws\Structures\CognitoIdentityProvider\DisassociateManagedLoginBranding;

trait DisassociateManagedLoginBrandingTrait
{
    /**
     * @param DisassociateManagedLoginBrandingRequest $args
     * @return DisassociateManagedLoginBrandingResponse
     */
    public function disassociateManagedLoginBranding(DisassociateManagedLoginBrandingRequest $args)
    {
        $result = parent::disassociateManagedLoginBranding($args->toArray());
        return new DisassociateManagedLoginBrandingResponse($result->toArray());
    }
}
