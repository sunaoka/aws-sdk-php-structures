<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetIdentityProviderConfig;

trait GetIdentityProviderConfigTrait
{
    /**
     * @param GetIdentityProviderConfigRequest $args
     * @return GetIdentityProviderConfigResponse
     */
    public function getIdentityProviderConfig(GetIdentityProviderConfigRequest $args)
    {
        $result = parent::getIdentityProviderConfig($args->toArray());
        return new GetIdentityProviderConfigResponse($result->toArray());
    }
}
