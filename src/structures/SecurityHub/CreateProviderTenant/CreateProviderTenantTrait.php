<?php

namespace Sunaoka\Aws\Structures\SecurityHub\CreateProviderTenant;

trait CreateProviderTenantTrait
{
    /**
     * @param CreateProviderTenantRequest $args
     * @return CreateProviderTenantResponse
     */
    public function createProviderTenant(CreateProviderTenantRequest $args)
    {
        $result = parent::createProviderTenant($args->toArray());
        return new CreateProviderTenantResponse($result->toArray());
    }
}
