<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\UpdateCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'CLIENT_SECRET_BASIC'|'CLIENT_SECRET_POST'|'NONE'|null $clientAuthenticationMethod
 * @property string $clientId
 * @property ClientSecretInput|null $clientSecret
 */
class ClientAuthenticationConfigurationInput extends Shape
{
    /**
     * @param array{
     *     clientAuthenticationMethod?: 'CLIENT_SECRET_BASIC'|'CLIENT_SECRET_POST'|'NONE'|null,
     *     clientId: string,
     *     clientSecret?: ClientSecretInput|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
