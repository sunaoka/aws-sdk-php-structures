<?php

namespace Sunaoka\Aws\Structures\SecurityHub\ListProviderTenants;

trait ListProviderTenantsTrait
{
    /**
     * @param ListProviderTenantsRequest $args
     * @return ListProviderTenantsResponse
     */
    public function listProviderTenants(ListProviderTenantsRequest $args)
    {
        $result = parent::listProviderTenants($args->toArray());
        return new ListProviderTenantsResponse($result->toArray());
    }
}
