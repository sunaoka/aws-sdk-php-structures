<?php

namespace Sunaoka\Aws\Structures\AppConfigCloudExtension\GetFlag\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $string
 * @property double|null $number
 * @property bool|null $boolean
 * @property list<string>|null $stringList
 * @property list<double>|null $numberList
 */
class FlagAttributeValue extends Shape
{
    /**
     * @param array{
     *     string?: string|null,
     *     number?: double|null,
     *     boolean?: bool|null,
     *     stringList?: list<string>|null,
     *     numberList?: list<double>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
