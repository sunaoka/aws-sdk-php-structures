<?php

namespace Sunaoka\Aws\Structures\Rds\DescribeDBClusterGroups;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $DBClusterGroupIdentifier
 * @property list<Shapes\Filter>|null $Filters
 * @property int|null $MaxRecords
 * @property string|null $Marker
 */
class DescribeDBClusterGroupsRequest extends Request
{
    /**
     * @param array{
     *     DBClusterGroupIdentifier?: string|null,
     *     Filters?: list<Shapes\Filter>|null,
     *     MaxRecords?: int|null,
     *     Marker?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
