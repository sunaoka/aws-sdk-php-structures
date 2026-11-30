<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\ListCredentialProviders;

trait ListCredentialProvidersTrait
{
    /**
     * @param ListCredentialProvidersRequest $args
     * @return ListCredentialProvidersResponse
     */
    public function listCredentialProviders(ListCredentialProvidersRequest $args)
    {
        $result = parent::listCredentialProviders($args->toArray());
        return new ListCredentialProvidersResponse($result->toArray());
    }
}
