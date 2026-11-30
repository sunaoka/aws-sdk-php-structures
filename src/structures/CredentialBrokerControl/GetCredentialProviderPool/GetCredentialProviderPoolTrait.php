<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\GetCredentialProviderPool;

trait GetCredentialProviderPoolTrait
{
    /**
     * @param GetCredentialProviderPoolRequest $args
     * @return GetCredentialProviderPoolResponse
     */
    public function getCredentialProviderPool(GetCredentialProviderPoolRequest $args)
    {
        $result = parent::getCredentialProviderPool($args->toArray());
        return new GetCredentialProviderPoolResponse($result->toArray());
    }
}
