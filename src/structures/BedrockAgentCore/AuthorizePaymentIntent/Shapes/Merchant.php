<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCore\AuthorizePaymentIntent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $name
 * @property string|null $website
 */
class Merchant extends Shape
{
    /**
     * @param array{
     *     name: string,
     *     website?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
