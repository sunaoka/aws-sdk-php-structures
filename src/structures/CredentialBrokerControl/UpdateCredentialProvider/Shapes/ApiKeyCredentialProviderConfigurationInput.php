<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\UpdateCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property ApiKeySecretInput|null $apiKeySecretInput
 */
class ApiKeyCredentialProviderConfigurationInput extends Shape
{
    /**
     * @param array{apiKeySecretInput?: ApiKeySecretInput|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
