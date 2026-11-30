<?php

namespace Sunaoka\Aws\Structures\Glue\CreateConnection\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $CredentialProviderArn
 * @property 'AUTHORIZATION_CODE'|'CLIENT_CREDENTIALS'|'JWT_BEARER'|'REFRESH_TOKEN'|'TOKEN_EXCHANGE'|null $OAuth2GrantType
 * @property list<string>|null $Scopes
 */
class CredentialBrokerProperties extends Shape
{
    /**
     * @param array{
     *     CredentialProviderArn?: string|null,
     *     OAuth2GrantType?: 'AUTHORIZATION_CODE'|'CLIENT_CREDENTIALS'|'JWT_BEARER'|'REFRESH_TOKEN'|'TOKEN_EXCHANGE'|null,
     *     Scopes?: list<string>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
