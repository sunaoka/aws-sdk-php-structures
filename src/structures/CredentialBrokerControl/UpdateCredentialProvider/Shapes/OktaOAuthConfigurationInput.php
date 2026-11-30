<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\UpdateCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property ClientAuthenticationConfigurationInput|null $clientAuthenticationConfiguration
 * @property string $oktaDomain
 * @property OnBehalfOfTokenExchangeConfigurationInput|null $onBehalfOfTokenExchangeConfiguration
 */
class OktaOAuthConfigurationInput extends Shape
{
    /**
     * @param array{
     *     clientAuthenticationConfiguration?: ClientAuthenticationConfigurationInput|null,
     *     oktaDomain: string,
     *     onBehalfOfTokenExchangeConfiguration?: OnBehalfOfTokenExchangeConfigurationInput|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
