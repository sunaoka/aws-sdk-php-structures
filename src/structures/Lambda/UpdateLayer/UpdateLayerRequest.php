<?php

namespace Sunaoka\Aws\Structures\Lambda\UpdateLayer;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $LayerName
 * @property string|null $Description
 */
class UpdateLayerRequest extends Request
{
    /**
     * @param array{
     *     LayerName: string,
     *     Description?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
