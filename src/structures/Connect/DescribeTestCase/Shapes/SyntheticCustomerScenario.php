<?php

namespace Sunaoka\Aws\Structures\Connect\DescribeTestCase\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Name
 * @property string|null $Goal
 * @property string|null $ExpectedOutcome
 * @property string|null $InitialQuery
 * @property ScenarioStopConditions|null $StopConditions
 * @property list<ScenarioKnownInput>|null $KnownInputs
 */
class SyntheticCustomerScenario extends Shape
{
    /**
     * @param array{
     *     Name?: string|null,
     *     Goal?: string|null,
     *     ExpectedOutcome?: string|null,
     *     InitialQuery?: string|null,
     *     StopConditions?: ScenarioStopConditions|null,
     *     KnownInputs?: list<ScenarioKnownInput>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
