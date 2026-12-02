<?php

namespace Sunaoka\Aws\Structures\Assurance\ListChatSessions\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $sessionId
 * @property \Aws\Api\DateTimeResult $lastMessageAt
 * @property int<0, max> $sequenceNumber
 */
class ChatSessionSummary extends Shape
{
    /**
     * @param array{
     *     sessionId: string,
     *     lastMessageAt: \Aws\Api\DateTimeResult,
     *     sequenceNumber: int<0, max>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
