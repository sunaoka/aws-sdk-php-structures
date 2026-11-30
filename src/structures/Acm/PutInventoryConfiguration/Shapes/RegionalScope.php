<?php

namespace Sunaoka\Aws\Structures\Acm\PutInventoryConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ALL_REGIONS'|'INCLUDE'|'EXCLUDE' $Mode
 * @property list<string>|null $Regions
 */
class RegionalScope extends Shape
{
    /**
     * @param array{
     *     Mode: 'ALL_REGIONS'|'INCLUDE'|'EXCLUDE',
     *     Regions?: list<string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
