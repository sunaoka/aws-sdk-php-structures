<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\UpdateCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property OAuthDiscovery|null $oauthDiscovery
 * @property ClientAuthenticationConfigurationOutput|null $clientAuthenticationConfiguration
 * @property OnBehalfOfTokenExchangeConfigurationOutput|null $onBehalfOfTokenExchangeConfiguration
 */
class SalesforceOAuthConfigurationOutput extends Shape
{
    /**
     * @param array{
     *     oauthDiscovery?: OAuthDiscovery|null,
     *     clientAuthenticationConfiguration?: ClientAuthenticationConfigurationOutput|null,
     *     onBehalfOfTokenExchangeConfiguration?: OnBehalfOfTokenExchangeConfigurationOutput|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
