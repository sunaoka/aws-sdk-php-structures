<?php

namespace Sunaoka\Aws\Structures\Context\ListChangeSetOperations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $stringValue
 * @property int|null $intValue
 * @property int|null $longValue
 * @property bool|null $boolValue
 * @property float|null $floatValue
 * @property double|null $doubleValue
 * @property list<string>|null $stringListValue
 * @property list<int>|null $intListValue
 * @property list<int>|null $longListValue
 * @property list<float>|null $floatListValue
 * @property list<double>|null $doubleListValue
 * @property list<bool>|null $boolListValue
 */
class AnyValue extends Shape
{
    /**
     * @param array{
     *     stringValue?: string|null,
     *     intValue?: int|null,
     *     longValue?: int|null,
     *     boolValue?: bool|null,
     *     floatValue?: float|null,
     *     doubleValue?: double|null,
     *     stringListValue?: list<string>|null,
     *     intListValue?: list<int>|null,
     *     longListValue?: list<int>|null,
     *     floatListValue?: list<float>|null,
     *     doubleListValue?: list<double>|null,
     *     boolListValue?: list<bool>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
