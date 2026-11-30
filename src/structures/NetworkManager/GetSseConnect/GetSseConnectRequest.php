<?php

namespace Sunaoka\Aws\Structures\NetworkManager\GetSseConnect;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $SseConnectId
 */
class GetSseConnectRequest extends Request
{
    /**
     * @param array{SseConnectId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
