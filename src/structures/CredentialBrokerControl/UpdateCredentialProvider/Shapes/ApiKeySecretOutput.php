<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\UpdateCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $apiKeySecretArn
 * @property 'MANAGED'|'EXTERNAL' $apiKeySecretSource
 * @property string|null $apiKeySecretJsonKey
 */
class ApiKeySecretOutput extends Shape
{
    /**
     * @param array{
     *     apiKeySecretArn: string,
     *     apiKeySecretSource: 'MANAGED'|'EXTERNAL',
     *     apiKeySecretJsonKey?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
