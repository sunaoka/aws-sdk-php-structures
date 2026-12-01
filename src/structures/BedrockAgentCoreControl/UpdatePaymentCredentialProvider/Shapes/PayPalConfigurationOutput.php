<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\UpdatePaymentCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $clientId
 * @property Secret $clientSecretArn
 * @property string|null $clientSecretJsonKey
 * @property 'MANAGED'|'EXTERNAL'|null $clientSecretSource
 * @property 'LIVE'|'SANDBOX' $environment
 */
class PayPalConfigurationOutput extends Shape
{
    /**
     * @param array{
     *     clientId: string,
     *     clientSecretArn: Secret,
     *     clientSecretJsonKey?: string|null,
     *     clientSecretSource?: 'MANAGED'|'EXTERNAL'|null,
     *     environment: 'LIVE'|'SANDBOX'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
