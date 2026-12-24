<?php

namespace Sunaoka\Aws\Structures\CognitoIdentityProvider\DisassociateTerms;

trait DisassociateTermsTrait
{
    /**
     * @param DisassociateTermsRequest $args
     * @return DisassociateTermsResponse
     */
    public function disassociateTerms(DisassociateTermsRequest $args)
    {
        $result = parent::disassociateTerms($args->toArray());
        return new DisassociateTermsResponse($result->toArray());
    }
}
