<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\PutIdentityProviderConfig;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 * @property string $IdentityProviderName
 * @property Shapes\IdentityProviderConfigRequest $IdentityProviderConfig
 * @property string|null $ClientToken
 */
class PutIdentityProviderConfigRequest extends Request
{
    /**
     * @param array{
     *     AppName: string,
     *     IdentityProviderName: string,
     *     IdentityProviderConfig: Shapes\IdentityProviderConfigRequest,
     *     ClientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
