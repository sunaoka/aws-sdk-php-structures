<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\RotateIdentityProviderSecret;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 * @property string $ClientSecret
 */
class RotateIdentityProviderSecretRequest extends Request
{
    /**
     * @param array{
     *     AppName: string,
     *     ClientSecret: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
