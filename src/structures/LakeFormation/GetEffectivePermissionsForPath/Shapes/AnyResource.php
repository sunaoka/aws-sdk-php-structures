<?php

namespace Sunaoka\Aws\Structures\LakeFormation\GetEffectivePermissionsForPath\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $CatalogId
 * @property 'TABLE'|'ALL' $ResourceType
 */
class AnyResource extends Shape
{
    /**
     * @param array{
     *     CatalogId?: string|null,
     *     ResourceType: 'TABLE'|'ALL'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
