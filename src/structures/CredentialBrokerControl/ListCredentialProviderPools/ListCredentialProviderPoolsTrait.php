<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\ListCredentialProviderPools;

trait ListCredentialProviderPoolsTrait
{
    /**
     * @param ListCredentialProviderPoolsRequest $args
     * @return ListCredentialProviderPoolsResponse
     */
    public function listCredentialProviderPools(ListCredentialProviderPoolsRequest $args)
    {
        $result = parent::listCredentialProviderPools($args->toArray());
        return new ListCredentialProviderPoolsResponse($result->toArray());
    }
}
