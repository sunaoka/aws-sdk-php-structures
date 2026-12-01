<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetIdentityProviderConfig\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property OidcConfigOutput|null $Oidc
 * @property IamIdentityCenterConfig|null $IamIdentityCenter
 */
class IdentityProviderConfig extends Shape
{
    /**
     * @param array{
     *     Oidc?: OidcConfigOutput|null,
     *     IamIdentityCenter?: IamIdentityCenterConfig|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
