<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\GetCredentialProvider;

trait GetCredentialProviderTrait
{
    /**
     * @param GetCredentialProviderRequest $args
     * @return GetCredentialProviderResponse
     */
    public function getCredentialProvider(GetCredentialProviderRequest $args)
    {
        $result = parent::getCredentialProvider($args->toArray());
        return new GetCredentialProviderResponse($result->toArray());
    }
}
