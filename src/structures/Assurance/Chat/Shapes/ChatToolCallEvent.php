<?php

namespace Sunaoka\Aws\Structures\Assurance\Chat\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $message
 * @property string|null $eventDescription
 */
class ChatToolCallEvent extends Shape
{
    /**
     * @param array{
     *     message?: string|null,
     *     eventDescription?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
