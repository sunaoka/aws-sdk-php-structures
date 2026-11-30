<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeSecondaryInterfaces\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Ipv6Address
 */
class SecondaryInterfaceIpv6Address extends Shape
{
    /**
     * @param array{Ipv6Address?: string|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
