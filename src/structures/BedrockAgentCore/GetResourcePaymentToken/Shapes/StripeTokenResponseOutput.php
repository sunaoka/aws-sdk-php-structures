<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCore\GetResourcePaymentToken\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $bearerToken
 * @property string|null $publishableKey
 */
class StripeTokenResponseOutput extends Shape
{
    /**
     * @param array{
     *     bearerToken: string,
     *     publishableKey?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
