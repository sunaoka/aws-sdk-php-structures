<?php

namespace Sunaoka\Aws\Structures\PcaConnectorAd\UpdateTemplate\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ALL'|null $PropertyType
 * @property KeyUsagePropertyFlags|null $PropertyFlags
 */
class KeyUsageProperty extends Shape
{
    /**
     * @param array{
     *     PropertyType?: 'ALL'|null,
     *     PropertyFlags?: KeyUsagePropertyFlags|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
