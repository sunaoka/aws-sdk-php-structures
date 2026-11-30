<?php

namespace Sunaoka\Aws\Structures\NetworkManager\UpdateSseConnect;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $SseConnectId
 * @property list<string>|null $SseRegions
 * @property string|null $Description
 * @property bool|null $DryRun
 */
class UpdateSseConnectRequest extends Request
{
    /**
     * @param array{
     *     SseConnectId: string,
     *     SseRegions?: list<string>|null,
     *     Description?: string|null,
     *     DryRun?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
