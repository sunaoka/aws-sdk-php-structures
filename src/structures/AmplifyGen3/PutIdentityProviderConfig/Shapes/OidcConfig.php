<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\PutIdentityProviderConfig\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $IssuerUrl
 * @property string $ClientId
 * @property string $ClientSecret
 * @property 'ID'|'ACCESS'|null $TokenType
 * @property list<string>|null $TokenValidations
 * @property string|null $AuthorizationEndpoint
 * @property string|null $TokenEndpoint
 * @property 'CODE'|'CODE_WITH_PKCE'|null $GrantType
 * @property 'OFFLINE_ACCESS_SCOPE'|'NO_SCOPE'|null $RefreshTokenStrategy
 * @property array<string, string>|null $AuthorizeRequestParams
 * @property array<string, string>|null $TokenRequestParams
 */
class OidcConfig extends Shape
{
    /**
     * @param array{
     *     IssuerUrl: string,
     *     ClientId: string,
     *     ClientSecret: string,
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
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
