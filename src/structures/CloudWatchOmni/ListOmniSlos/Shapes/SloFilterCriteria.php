<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\ListOmniSlos\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $namePrefix
 * @property list<string>|null $names
 * @property list<string>|null $ids
 * @property list<'OK'|'WARNING'|'CRITICAL'|'NODATA'>|null $stateValue
 */
class SloFilterCriteria extends Shape
{
    /**
     * @param array{
     *     namePrefix?: string|null,
     *     names?: list<string>|null,
     *     ids?: list<string>|null,
     *     stateValue?: list<'OK'|'WARNING'|'CRITICAL'|'NODATA'>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
