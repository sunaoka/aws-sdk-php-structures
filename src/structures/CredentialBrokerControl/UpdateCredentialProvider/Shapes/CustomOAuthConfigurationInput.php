<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\UpdateCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property ClientAuthenticationConfigurationInput|null $clientAuthenticationConfiguration
 * @property OAuthDiscovery $oauthDiscovery
 * @property OnBehalfOfTokenExchangeConfigurationInput|null $onBehalfOfTokenExchangeConfiguration
 */
class CustomOAuthConfigurationInput extends Shape
{
    /**
     * @param array{
     *     clientAuthenticationConfiguration?: ClientAuthenticationConfigurationInput|null,
     *     oauthDiscovery: OAuthDiscovery,
     *     onBehalfOfTokenExchangeConfiguration?: OnBehalfOfTokenExchangeConfigurationInput|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
