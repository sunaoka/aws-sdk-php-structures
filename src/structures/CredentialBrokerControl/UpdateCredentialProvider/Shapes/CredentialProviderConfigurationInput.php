<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\UpdateCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property OAuthCredentialProviderConfigurationInput|null $oauthConfiguration
 * @property ApiKeyCredentialProviderConfigurationInput|null $apiKeyConfiguration
 */
class CredentialProviderConfigurationInput extends Shape
{
    /**
     * @param array{
     *     oauthConfiguration?: OAuthCredentialProviderConfigurationInput|null,
     *     apiKeyConfiguration?: ApiKeyCredentialProviderConfigurationInput|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
