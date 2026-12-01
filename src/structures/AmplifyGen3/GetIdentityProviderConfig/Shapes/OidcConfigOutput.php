<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetIdentityProviderConfig\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $IssuerUrl
 * @property string|null $ClientId
 * @property 'ID'|'ACCESS'|null $TokenType
 * @property list<string>|null $TokenValidations
 * @property string|null $AuthorizationEndpoint
 * @property string|null $TokenEndpoint
 * @property 'CODE'|'CODE_WITH_PKCE'|null $GrantType
 * @property 'OFFLINE_ACCESS_SCOPE'|'NO_SCOPE'|null $RefreshTokenStrategy
 * @property array<string, string>|null $AuthorizeRequestParams
 * @property array<string, string>|null $TokenRequestParams
 */
class OidcConfigOutput extends Shape
{
    /**
     * @param array{
     *     IssuerUrl?: string|null,
     *     ClientId?: string|null,
     *     TokenType?: 'ID'|'ACCESS'|null,
     *     TokenValidations?: list<string>|null,
     *     AuthorizationEndpoint?: string|null,
     *     TokenEndpoint?: string|null,
     *     GrantType?: 'CODE'|'CODE_WITH_PKCE'|null,
     *     RefreshTokenStrategy?: 'OFFLINE_ACCESS_SCOPE'|'NO_SCOPE'|null,
     *     AuthorizeRequestParams?: array<string, string>|null,
     *     TokenRequestParams?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
