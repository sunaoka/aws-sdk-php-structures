<?php

namespace Sunaoka\Aws\Structures\Context\ExecuteSql\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property bool|null $nullValue
 * @property bool|null $booleanValue
 * @property int|null $longValue
 * @property double|null $doubleValue
 * @property string|null $stringValue
 * @property \Psr\Http\Message\StreamInterface|null $blobValue
 * @property string|null $jsonValue
 */
class SqlValue extends Shape
{
    /**
     * @param array{
     *     nullValue?: bool|null,
     *     booleanValue?: bool|null,
     *     longValue?: int|null,
     *     doubleValue?: double|null,
     *     stringValue?: string|null,
     *     blobValue?: \Psr\Http\Message\StreamInterface|null,
     *     jsonValue?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
