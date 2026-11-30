<?php

namespace Sunaoka\Aws\Structures\NetworkManager\DeleteSseConnect;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $SseConnectId
 * @property bool|null $DryRun
 */
class DeleteSseConnectRequest extends Request
{
    /**
     * @param array{
     *     SseConnectId: string,
     *     DryRun?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
