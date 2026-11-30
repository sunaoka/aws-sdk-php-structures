<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\UpdateCredentialProvider;

trait UpdateCredentialProviderTrait
{
    /**
     * @param UpdateCredentialProviderRequest $args
     * @return UpdateCredentialProviderResponse
     */
    public function updateCredentialProvider(UpdateCredentialProviderRequest $args)
    {
        $result = parent::updateCredentialProvider($args->toArray());
        return new UpdateCredentialProviderResponse($result->toArray());
    }
}
