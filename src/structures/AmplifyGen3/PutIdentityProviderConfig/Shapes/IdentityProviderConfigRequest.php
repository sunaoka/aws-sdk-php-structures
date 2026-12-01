<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\PutIdentityProviderConfig\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property OidcConfig|null $Oidc
 * @property IamIdentityCenterConfig|null $IamIdentityCenter
 */
class IdentityProviderConfigRequest extends Shape
{
    /**
     * @param array{
     *     Oidc?: OidcConfig|null,
     *     IamIdentityCenter?: IamIdentityCenterConfig|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
