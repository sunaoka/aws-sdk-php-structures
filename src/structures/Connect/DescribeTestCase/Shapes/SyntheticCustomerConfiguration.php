<?php

namespace Sunaoka\Aws\Structures\Connect\DescribeTestCase\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property bool $Enabled
 * @property SyntheticCustomerPersona|null $Persona
 * @property SyntheticCustomerScenario|null $Scenario
 */
class SyntheticCustomerConfiguration extends Shape
{
    /**
     * @param array{
     *     Enabled: bool,
     *     Persona?: SyntheticCustomerPersona|null,
     *     Scenario?: SyntheticCustomerScenario|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
