<?php

namespace Sunaoka\Aws\Structures\Assurance\Chat;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $message
 * @property string|null $sessionId
 * @property string $environmentArn
 * @property int<0, max>|null $expectedSequenceNumber
 */
class ChatRequest extends Request
{
    /**
     * @param array{
     *     message: string,
     *     sessionId?: string|null,
     *     environmentArn: string,
     *     expectedSequenceNumber?: int<0, max>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
