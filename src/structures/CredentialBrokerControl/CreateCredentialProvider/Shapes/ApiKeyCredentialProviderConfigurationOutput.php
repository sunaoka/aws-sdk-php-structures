<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\CreateCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property ApiKeySecretOutput|null $apiKeySecretOutput
 */
class ApiKeyCredentialProviderConfigurationOutput extends Shape
{
    /**
     * @param array{apiKeySecretOutput?: ApiKeySecretOutput|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
