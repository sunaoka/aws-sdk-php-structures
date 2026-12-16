<?php

namespace Sunaoka\Aws\Structures\SageMaker\DescribePartnerApp\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $EventBusName
 */
class PartnerAppEventBridgeConfiguration extends Shape
{
    /**
     * @param array{EventBusName: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
