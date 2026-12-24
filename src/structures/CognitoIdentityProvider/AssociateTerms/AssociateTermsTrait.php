<?php

namespace Sunaoka\Aws\Structures\CognitoIdentityProvider\AssociateTerms;

trait AssociateTermsTrait
{
    /**
     * @param AssociateTermsRequest $args
     * @return AssociateTermsResponse
     */
    public function associateTerms(AssociateTermsRequest $args)
    {
        $result = parent::associateTerms($args->toArray());
        return new AssociateTermsResponse($result->toArray());
    }
}
