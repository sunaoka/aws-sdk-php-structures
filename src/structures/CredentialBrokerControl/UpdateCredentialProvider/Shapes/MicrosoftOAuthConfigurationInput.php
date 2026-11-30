<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\UpdateCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property ClientAuthenticationConfigurationInput|null $clientAuthenticationConfiguration
 * @property string|null $tenantId
 * @property OnBehalfOfTokenExchangeConfigurationInput|null $onBehalfOfTokenExchangeConfiguration
 */
class MicrosoftOAuthConfigurationInput extends Shape
{
    /**
     * @param array{
     *     clientAuthenticationConfiguration?: ClientAuthenticationConfigurationInput|null,
     *     tenantId?: string|null,
     *     onBehalfOfTokenExchangeConfiguration?: OnBehalfOfTokenExchangeConfigurationInput|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
