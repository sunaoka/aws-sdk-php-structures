<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\CreateCredentialProviderPool;

trait CreateCredentialProviderPoolTrait
{
    /**
     * @param CreateCredentialProviderPoolRequest $args
     * @return CreateCredentialProviderPoolResponse
     */
    public function createCredentialProviderPool(CreateCredentialProviderPoolRequest $args)
    {
        $result = parent::createCredentialProviderPool($args->toArray());
        return new CreateCredentialProviderPoolResponse($result->toArray());
    }
}
