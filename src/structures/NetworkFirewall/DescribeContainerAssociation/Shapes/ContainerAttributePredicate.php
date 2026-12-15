<?php

namespace Sunaoka\Aws\Structures\NetworkFirewall\DescribeContainerAssociation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Key
 * @property string $Value
 * @property bool|null $Negated
 */
class ContainerAttributePredicate extends Shape
{
    /**
     * @param array{
     *     Key: string,
     *     Value: string,
     *     Negated?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
