<?php

namespace Sunaoka\Aws\Structures\Context\TraverseAgentContext\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $authorizationUrl
 * @property string|null $message
 */
class AuthorizationRequired extends Shape
{
    /**
     * @param array{
     *     authorizationUrl: string,
     *     message?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
