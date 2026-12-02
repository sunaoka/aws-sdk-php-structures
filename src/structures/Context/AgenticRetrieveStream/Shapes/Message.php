<?php

namespace Sunaoka\Aws\Structures\Context\AgenticRetrieveStream\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'USER'|'ASSISTANT' $role
 * @property string $content
 */
class Message extends Shape
{
    /**
     * @param array{
     *     role: 'USER'|'ASSISTANT',
     *     content: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
