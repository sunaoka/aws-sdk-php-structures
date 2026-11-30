<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\UpdateCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property ClientAuthenticationConfigurationInput|null $clientAuthenticationConfiguration
 * @property string $userPoolId
 * @property string|null $cognitoRegion
 * @property OnBehalfOfTokenExchangeConfigurationInput|null $onBehalfOfTokenExchangeConfiguration
 */
class CognitoOAuthConfigurationInput extends Shape
{
    /**
     * @param array{
     *     clientAuthenticationConfiguration?: ClientAuthenticationConfigurationInput|null,
     *     userPoolId: string,
     *     cognitoRegion?: string|null,
     *     onBehalfOfTokenExchangeConfiguration?: OnBehalfOfTokenExchangeConfigurationInput|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
