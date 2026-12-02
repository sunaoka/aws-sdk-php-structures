<?php

namespace Sunaoka\Aws\Structures\Context\SearchAgentContext\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $stringValue
 * @property double|null $numberValue
 * @property bool|null $booleanValue
 * @property list<string>|null $stringListValue
 */
class FilterValue extends Shape
{
    /**
     * @param array{
     *     stringValue?: string|null,
     *     numberValue?: double|null,
     *     booleanValue?: bool|null,
     *     stringListValue?: list<string>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
