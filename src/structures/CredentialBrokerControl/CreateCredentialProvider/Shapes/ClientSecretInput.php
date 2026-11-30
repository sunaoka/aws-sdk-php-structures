<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\CreateCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $clientSecret
 * @property SecretReference|null $clientSecretReference
 */
class ClientSecretInput extends Shape
{
    /**
     * @param array{
     *     clientSecret?: string|null,
     *     clientSecretReference?: SecretReference|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
