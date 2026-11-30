<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\CreateCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property ClientAuthenticationConfigurationInput|null $requesterClientAuthenticationConfiguration
 * @property Unit|null $noClient
 */
class TokenExchangeRequesterConfigurationInput extends Shape
{
    /**
     * @param array{
     *     requesterClientAuthenticationConfiguration?: ClientAuthenticationConfigurationInput|null,
     *     noClient?: Unit|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
