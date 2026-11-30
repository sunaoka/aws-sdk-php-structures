<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\DeleteCredentialProvider;

trait DeleteCredentialProviderTrait
{
    /**
     * @param DeleteCredentialProviderRequest $args
     * @return DeleteCredentialProviderResponse
     */
    public function deleteCredentialProvider(DeleteCredentialProviderRequest $args)
    {
        $result = parent::deleteCredentialProvider($args->toArray());
        return new DeleteCredentialProviderResponse($result->toArray());
    }
}
