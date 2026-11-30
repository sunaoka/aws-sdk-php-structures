<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\CreateCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property OAuthCredentialProviderConfigurationOutput|null $oauthConfiguration
 * @property ApiKeyCredentialProviderConfigurationOutput|null $apiKeyConfiguration
 */
class CredentialProviderConfigurationOutput extends Shape
{
    /**
     * @param array{
     *     oauthConfiguration?: OAuthCredentialProviderConfigurationOutput|null,
     *     apiKeyConfiguration?: ApiKeyCredentialProviderConfigurationOutput|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
