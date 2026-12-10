<?php

namespace Sunaoka\Aws\Structures\Lambda\CreateLayer;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $LayerName
 * @property string|null $Description
 * @property array<string, string>|null $Tags
 */
class CreateLayerRequest extends Request
{
    /**
     * @param array{
     *     LayerName: string,
     *     Description?: string|null,
     *     Tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
