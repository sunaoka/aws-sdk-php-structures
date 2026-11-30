<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\UpdateCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<'CLIENT_CREDENTIALS'|'TOKEN_EXCHANGE'|'JWT_AUTHORIZATION_GRANT'|'AUTHORIZATION_CODE'>|null $allowedGrantTypes
 * @property OAuthVendorConfigurationInput|null $vendorConfigurationInput
 * @property list<string>|null $allowedSessionBindingUrls
 * @property ProviderEncryptionConfiguration|null $providerEncryptionConfiguration
 */
class OAuthCredentialProviderConfigurationInput extends Shape
{
    /**
     * @param array{
     *     allowedGrantTypes?: list<'CLIENT_CREDENTIALS'|'TOKEN_EXCHANGE'|'JWT_AUTHORIZATION_GRANT'|'AUTHORIZATION_CODE'>|null,
     *     vendorConfigurationInput?: OAuthVendorConfigurationInput|null,
     *     allowedSessionBindingUrls?: list<string>|null,
     *     providerEncryptionConfiguration?: ProviderEncryptionConfiguration|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
