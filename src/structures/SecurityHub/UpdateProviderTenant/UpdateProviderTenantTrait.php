<?php

namespace Sunaoka\Aws\Structures\SecurityHub\UpdateProviderTenant;

trait UpdateProviderTenantTrait
{
    /**
     * @param UpdateProviderTenantRequest $args
     * @return UpdateProviderTenantResponse
     */
    public function updateProviderTenant(UpdateProviderTenantRequest $args)
    {
        $result = parent::updateProviderTenant($args->toArray());
        return new UpdateProviderTenantResponse($result->toArray());
    }
}
