<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\RotateIdentityProviderSecret;

trait RotateIdentityProviderSecretTrait
{
    /**
     * @param RotateIdentityProviderSecretRequest $args
     * @return RotateIdentityProviderSecretResponse
     */
    public function rotateIdentityProviderSecret(RotateIdentityProviderSecretRequest $args)
    {
        $result = parent::rotateIdentityProviderSecret($args->toArray());
        return new RotateIdentityProviderSecretResponse($result->toArray());
    }
}
