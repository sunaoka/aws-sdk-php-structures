<?php

namespace Sunaoka\Aws\Structures\Ec2\ModifySecurityGroupAttribute\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int|null $Value
 * @property 'modify-in-progress'|'modify-complete'|'modify-failed'|null $Status
 * @property string|null $Message
 */
class MaxRulesUpdate extends Shape
{
    /**
     * @param array{
     *     Value?: int|null,
     *     Status?: 'modify-in-progress'|'modify-complete'|'modify-failed'|null,
     *     Message?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
