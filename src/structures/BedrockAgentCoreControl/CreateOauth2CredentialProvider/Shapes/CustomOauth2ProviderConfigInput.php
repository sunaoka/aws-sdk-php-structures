<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\CreateOauth2CredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property Oauth2Discovery $oauthDiscovery
 * @property string|null $clientId
 * @property string|null $clientSecret
 * @property SecretReference|null $clientSecretConfig
 * @property 'MANAGED'|'EXTERNAL'|null $clientSecretSource
 * @property OnBehalfOfTokenExchangeConfigType|null $onBehalfOfTokenExchangeConfig
 * @property TokenRefreshConfigType|null $tokenRefreshConfig
 * @property 'CLIENT_SECRET_BASIC'|'CLIENT_SECRET_POST'|'AWS_IAM_ID_TOKEN_JWT'|'PRIVATE_KEY_JWT'|null $clientAuthenticationMethod
 * @property PrivateKeyJwtConfig|null $privateKeyJwtConfig
 * @property PrivateEndpoint|null $privateEndpoint
 * @property list<PrivateEndpointOverride>|null $privateEndpointOverrides
 * @property list<CertificateConfiguration>|null $certificateConfigurations
 */
class CustomOauth2ProviderConfigInput extends Shape
{
    /**
     * @param array{
     *     oauthDiscovery: Oauth2Discovery,
     *     clientId?: string|null,
     *     clientSecret?: string|null,
     *     clientSecretConfig?: SecretReference|null,
     *     clientSecretSource?: 'MANAGED'|'EXTERNAL'|null,
     *     onBehalfOfTokenExchangeConfig?: OnBehalfOfTokenExchangeConfigType|null,
     *     tokenRefreshConfig?: TokenRefreshConfigType|null,
     *     clientAuthenticationMethod?: 'CLIENT_SECRET_BASIC'|'CLIENT_SECRET_POST'|'AWS_IAM_ID_TOKEN_JWT'|'PRIVATE_KEY_JWT'|null,
     *     privateKeyJwtConfig?: PrivateKeyJwtConfig|null,
     *     privateEndpoint?: PrivateEndpoint|null,
     *     privateEndpointOverrides?: list<PrivateEndpointOverride>|null,
     *     certificateConfigurations?: list<CertificateConfiguration>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
