<?php

namespace Sunaoka\Aws\Structures\CredentialBroker\GetOAuthToken;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $credentialProviderArn
 * @property 'CLIENT_CREDENTIALS'|'TOKEN_EXCHANGE'|'JWT_AUTHORIZATION_GRANT'|'AUTHORIZATION_CODE' $grantType
 * @property list<string>|null $scopes
 * @property list<string>|null $resources
 * @property list<string>|null $audiences
 * @property array<string, string>|null $customParameters
 * @property bool|null $forceAuthentication
 * @property string|null $sessionUri
 */
class GetOAuthTokenRequest extends Request
{
    /**
     * @param array{
     *     credentialProviderArn: string,
     *     grantType: 'CLIENT_CREDENTIALS'|'TOKEN_EXCHANGE'|'JWT_AUTHORIZATION_GRANT'|'AUTHORIZATION_CODE',
     *     scopes?: list<string>|null,
     *     resources?: list<string>|null,
     *     audiences?: list<string>|null,
     *     customParameters?: array<string, string>|null,
     *     forceAuthentication?: bool|null,
     *     sessionUri?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
