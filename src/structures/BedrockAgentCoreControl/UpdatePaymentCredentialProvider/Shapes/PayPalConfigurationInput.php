<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\UpdatePaymentCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $clientId
 * @property string|null $clientSecret
 * @property 'MANAGED'|'EXTERNAL'|null $clientSecretSource
 * @property SecretReference|null $clientSecretConfig
 * @property 'LIVE'|'SANDBOX' $environment
 */
class PayPalConfigurationInput extends Shape
{
    /**
     * @param array{
     *     clientId: string,
     *     clientSecret?: string|null,
     *     clientSecretSource?: 'MANAGED'|'EXTERNAL'|null,
     *     clientSecretConfig?: SecretReference|null,
     *     environment: 'LIVE'|'SANDBOX'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
