<?php

namespace Sunaoka\Aws\Structures\NetworkManager\CreateSseConnectAttachment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property Attachment|null $Attachment
 * @property string|null $SseConnectArn
 */
class SseConnectAttachment extends Shape
{
    /**
     * @param array{
     *     Attachment?: Attachment|null,
     *     SseConnectArn?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
