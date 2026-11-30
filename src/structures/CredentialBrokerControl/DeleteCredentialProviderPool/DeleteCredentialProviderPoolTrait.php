<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\DeleteCredentialProviderPool;

trait DeleteCredentialProviderPoolTrait
{
    /**
     * @param DeleteCredentialProviderPoolRequest $args
     * @return DeleteCredentialProviderPoolResponse
     */
    public function deleteCredentialProviderPool(DeleteCredentialProviderPoolRequest $args)
    {
        $result = parent::deleteCredentialProviderPool($args->toArray());
        return new DeleteCredentialProviderPoolResponse($result->toArray());
    }
}
