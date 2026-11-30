<?php

namespace Sunaoka\Aws\Structures\NetworkManager\UpdateSseConnect\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $RegionName
 */
class SseConnectAttachmentRegion extends Shape
{
    /**
     * @param array{RegionName?: string|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
