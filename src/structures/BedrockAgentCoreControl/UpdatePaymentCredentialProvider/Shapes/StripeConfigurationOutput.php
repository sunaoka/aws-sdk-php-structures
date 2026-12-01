<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\UpdatePaymentCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property Secret $restrictedKeyArn
 * @property string|null $restrictedKeyJsonKey
 * @property 'MANAGED'|'EXTERNAL'|null $restrictedKeySource
 * @property string|null $connectedAccountId
 * @property string|null $publishableKey
 */
class StripeConfigurationOutput extends Shape
{
    /**
     * @param array{
     *     restrictedKeyArn: Secret,
     *     restrictedKeyJsonKey?: string|null,
     *     restrictedKeySource?: 'MANAGED'|'EXTERNAL'|null,
     *     connectedAccountId?: string|null,
     *     publishableKey?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
