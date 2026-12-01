<?php

namespace Sunaoka\Aws\Structures\QConnect\CreateAIAgentVersion\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'CUSTOMER_PROFILE'|'CASES'|'EMAIL'|'TASK' $dataRequestType
 * @property int<1, 150000>|null $maxSingleContextCharacters
 */
class DataRequestFulfillmentConfiguration extends Shape
{
    /**
     * @param array{
     *     dataRequestType: 'CUSTOMER_PROFILE'|'CASES'|'EMAIL'|'TASK',
     *     maxSingleContextCharacters?: int<1, 150000>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
