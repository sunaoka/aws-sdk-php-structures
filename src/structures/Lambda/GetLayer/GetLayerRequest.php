<?php

namespace Sunaoka\Aws\Structures\Lambda\GetLayer;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $LayerName
 */
class GetLayerRequest extends Request
{
    /**
     * @param array{LayerName: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
