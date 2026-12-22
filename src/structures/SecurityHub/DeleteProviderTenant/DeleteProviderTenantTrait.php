<?php

namespace Sunaoka\Aws\Structures\SecurityHub\DeleteProviderTenant;

trait DeleteProviderTenantTrait
{
    /**
     * @param DeleteProviderTenantRequest $args
     * @return DeleteProviderTenantResponse
     */
    public function deleteProviderTenant(DeleteProviderTenantRequest $args)
    {
        $result = parent::deleteProviderTenant($args->toArray());
        return new DeleteProviderTenantResponse($result->toArray());
    }
}
