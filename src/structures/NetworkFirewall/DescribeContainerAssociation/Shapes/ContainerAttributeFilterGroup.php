<?php

namespace Sunaoka\Aws\Structures\NetworkFirewall\DescribeContainerAssociation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<ContainerAttributePredicate>|null $AttributeFilters
 */
class ContainerAttributeFilterGroup extends Shape
{
    /**
     * @param array{AttributeFilters?: list<ContainerAttributePredicate>|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
