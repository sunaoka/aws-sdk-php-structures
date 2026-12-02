<?php

namespace Sunaoka\Aws\Structures\Assurance\Chat\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property ChatChunkEvent|null $chunk
 * @property ChatToolCallEvent|null $toolCall
 * @property ChatResponseEvent|null $response
 * @property ChatErrorEvent|null $error
 */
class ChatEventStream extends Shape
{
    /**
     * @param array{
     *     chunk?: ChatChunkEvent|null,
     *     toolCall?: ChatToolCallEvent|null,
     *     response?: ChatResponseEvent|null,
     *     error?: ChatErrorEvent|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
