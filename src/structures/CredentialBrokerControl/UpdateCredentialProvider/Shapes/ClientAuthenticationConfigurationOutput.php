<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\UpdateCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'CLIENT_SECRET_BASIC'|'CLIENT_SECRET_POST'|'NONE'|null $clientAuthenticationMethod
 * @property string|null $clientId
 * @property string|null $clientSecretArn
 * @property string|null $clientSecretJsonKey
 * @property 'MANAGED'|'EXTERNAL'|null $clientSecretSource
 */
class ClientAuthenticationConfigurationOutput extends Shape
{
    /**
     * @param array{
     *     clientAuthenticationMethod?: 'CLIENT_SECRET_BASIC'|'CLIENT_SECRET_POST'|'NONE'|null,
     *     clientId?: string|null,
     *     clientSecretArn?: string|null,
     *     clientSecretJsonKey?: string|null,
     *     clientSecretSource?: 'MANAGED'|'EXTERNAL'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
