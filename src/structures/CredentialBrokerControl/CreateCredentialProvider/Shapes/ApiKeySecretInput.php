<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\CreateCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $apiKey
 * @property SecretReference|null $apiKeySecretReference
 */
class ApiKeySecretInput extends Shape
{
    /**
     * @param array{
     *     apiKey?: string|null,
     *     apiKeySecretReference?: SecretReference|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
