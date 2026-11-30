<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\CreateCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<'CLIENT_CREDENTIALS'|'TOKEN_EXCHANGE'|'JWT_AUTHORIZATION_GRANT'|'AUTHORIZATION_CODE'> $allowedGrantTypes
 * @property OAuthVendorConfigurationOutput|null $vendorConfigurationOutput
 * @property EncryptionConfiguration|null $encryptionConfiguration
 * @property 'INHERITED'|'PROVIDER_OVERRIDE'|null $encryptionSource
 * @property string|null $identityCenterApplicationArn
 * @property string|null $idcInstanceArn
 * @property list<string>|null $allowedSessionBindingUrls
 * @property list<string>|null $callbackUrls
 */
class OAuthCredentialProviderConfigurationOutput extends Shape
{
    /**
     * @param array{
     *     allowedGrantTypes: list<'CLIENT_CREDENTIALS'|'TOKEN_EXCHANGE'|'JWT_AUTHORIZATION_GRANT'|'AUTHORIZATION_CODE'>,
     *     vendorConfigurationOutput?: OAuthVendorConfigurationOutput|null,
     *     encryptionConfiguration?: EncryptionConfiguration|null,
     *     encryptionSource?: 'INHERITED'|'PROVIDER_OVERRIDE'|null,
     *     identityCenterApplicationArn?: string|null,
     *     idcInstanceArn?: string|null,
     *     allowedSessionBindingUrls?: list<string>|null,
     *     callbackUrls?: list<string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
