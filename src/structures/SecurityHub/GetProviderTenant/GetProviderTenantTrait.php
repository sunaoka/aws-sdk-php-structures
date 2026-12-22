<?php

namespace Sunaoka\Aws\Structures\SecurityHub\GetProviderTenant;

trait GetProviderTenantTrait
{
    /**
     * @param GetProviderTenantRequest $args
     * @return GetProviderTenantResponse
     */
    public function getProviderTenant(GetProviderTenantRequest $args)
    {
        $result = parent::getProviderTenant($args->toArray());
        return new GetProviderTenantResponse($result->toArray());
    }
}
