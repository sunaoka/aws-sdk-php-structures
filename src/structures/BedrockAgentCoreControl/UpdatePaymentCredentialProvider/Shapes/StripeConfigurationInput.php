<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\UpdatePaymentCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $restrictedKey
 * @property 'MANAGED'|'EXTERNAL'|null $restrictedKeySource
 * @property SecretReference|null $restrictedKeyConfig
 * @property string|null $publishableKey
 */
class StripeConfigurationInput extends Shape
{
    /**
     * @param array{
     *     restrictedKey?: string|null,
     *     restrictedKeySource?: 'MANAGED'|'EXTERNAL'|null,
     *     restrictedKeyConfig?: SecretReference|null,
     *     publishableKey?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
