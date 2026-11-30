<?php

namespace Sunaoka\Aws\Structures\Acm\ListInventoryUsages\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'HOST'|'EKS_POD' $ResourceType
 * @property string $Value
 */
class ResourceIdentifier extends Shape
{
    /**
     * @param array{
     *     ResourceType: 'HOST'|'EKS_POD',
     *     Value: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
