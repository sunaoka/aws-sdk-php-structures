<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\SynchronizeGatewayTargets\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $providerArn
 * @property list<string> $scopes
 * @property array<string, string>|null $customParameters
 * @property 'CLIENT_CREDENTIALS'|'AUTHORIZATION_CODE'|'TOKEN_EXCHANGE'|null $grantType
 * @property string|null $defaultReturnUrl
 * @property bool|null $enableScopeDiscovery
 */
class OAuthCredentialProvider extends Shape
{
    /**
     * @param array{
     *     providerArn: string,
     *     scopes: list<string>,
     *     customParameters?: array<string, string>|null,
     *     grantType?: 'CLIENT_CREDENTIALS'|'AUTHORIZATION_CODE'|'TOKEN_EXCHANGE'|null,
     *     defaultReturnUrl?: string|null,
     *     enableScopeDiscovery?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
