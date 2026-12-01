<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\DeleteIdentityProviderConfig;

trait DeleteIdentityProviderConfigTrait
{
    /**
     * @param DeleteIdentityProviderConfigRequest $args
     * @return DeleteIdentityProviderConfigResponse
     */
    public function deleteIdentityProviderConfig(DeleteIdentityProviderConfigRequest $args)
    {
        $result = parent::deleteIdentityProviderConfig($args->toArray());
        return new DeleteIdentityProviderConfigResponse($result->toArray());
    }
}
