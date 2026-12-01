<?php

namespace Sunaoka\Aws\Structures\Connect\DescribeTestCase\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $InputName
 * @property string $InputValue
 */
class ScenarioKnownInput extends Shape
{
    /**
     * @param array{
     *     InputName: string,
     *     InputValue: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
