<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\CreateCredentialProvider;

trait CreateCredentialProviderTrait
{
    /**
     * @param CreateCredentialProviderRequest $args
     * @return CreateCredentialProviderResponse
     */
    public function createCredentialProvider(CreateCredentialProviderRequest $args)
    {
        $result = parent::createCredentialProvider($args->toArray());
        return new CreateCredentialProviderResponse($result->toArray());
    }
}
