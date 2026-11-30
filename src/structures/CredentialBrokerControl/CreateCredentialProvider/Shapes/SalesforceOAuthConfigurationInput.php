<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\CreateCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property ClientAuthenticationConfigurationInput|null $clientAuthenticationConfiguration
 * @property string $instanceUrl
 * @property OnBehalfOfTokenExchangeConfigurationInput|null $onBehalfOfTokenExchangeConfiguration
 */
class SalesforceOAuthConfigurationInput extends Shape
{
    /**
     * @param array{
     *     clientAuthenticationConfiguration?: ClientAuthenticationConfigurationInput|null,
     *     instanceUrl: string,
     *     onBehalfOfTokenExchangeConfiguration?: OnBehalfOfTokenExchangeConfigurationInput|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
