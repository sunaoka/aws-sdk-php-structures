<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\CreateCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property ClientAuthenticationConfigurationOutput|null $requesterClientAuthenticationConfiguration
 * @property Unit|null $noClient
 */
class TokenExchangeRequesterConfigurationOutput extends Shape
{
    /**
     * @param array{
     *     requesterClientAuthenticationConfiguration?: ClientAuthenticationConfigurationOutput|null,
     *     noClient?: Unit|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
