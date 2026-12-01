<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCore\GetResourcePaymentToken\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $bearerToken
 * @property int|null $tokenExpiry
 * @property string|null $scope
 * @property 'LIVE'|'SANDBOX'|null $environment
 */
class PayPalTokenResponseOutput extends Shape
{
    /**
     * @param array{
     *     bearerToken: string,
     *     tokenExpiry?: int|null,
     *     scope?: string|null,
     *     environment?: 'LIVE'|'SANDBOX'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
