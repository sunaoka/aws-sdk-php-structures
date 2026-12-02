<?php

namespace Sunaoka\Aws\Structures\Assurance\GetChatMessages\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'user'|'agent' $author
 * @property string $content
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property int<0, max> $sequenceNumber
 */
class ChatMessage extends Shape
{
    /**
     * @param array{
     *     author: 'user'|'agent',
     *     content: string,
     *     createdAt: \Aws\Api\DateTimeResult,
     *     sequenceNumber: int<0, max>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
