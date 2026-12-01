<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\PutIdentityProviderConfig;

trait PutIdentityProviderConfigTrait
{
    /**
     * @param PutIdentityProviderConfigRequest $args
     * @return PutIdentityProviderConfigResponse
     */
    public function putIdentityProviderConfig(PutIdentityProviderConfigRequest $args)
    {
        $result = parent::putIdentityProviderConfig($args->toArray());
        return new PutIdentityProviderConfigResponse($result->toArray());
    }
}
