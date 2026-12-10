<?php

namespace Sunaoka\Aws\Structures\Lambda\DeleteLayer;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $LayerName
 */
class DeleteLayerRequest extends Request
{
    /**
     * @param array{LayerName: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
