<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\UpdateCredentialProviderPool;

trait UpdateCredentialProviderPoolTrait
{
    /**
     * @param UpdateCredentialProviderPoolRequest $args
     * @return UpdateCredentialProviderPoolResponse
     */
    public function updateCredentialProviderPool(UpdateCredentialProviderPoolRequest $args)
    {
        $result = parent::updateCredentialProviderPool($args->toArray());
        return new UpdateCredentialProviderPoolResponse($result->toArray());
    }
}
