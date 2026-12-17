<?php

namespace Sunaoka\Aws\Structures\SesV2\PutAccountVdmAttributes\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ENABLED'|'DISABLED'|null $OptimizedSharedDelivery
 * @property 'MANUAL'|'AUTO'|null $ActionMode
 */
class GuardianAttributes extends Shape
{
    /**
     * @param array{
     *     OptimizedSharedDelivery?: 'ENABLED'|'DISABLED'|null,
     *     ActionMode?: 'MANUAL'|'AUTO'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
