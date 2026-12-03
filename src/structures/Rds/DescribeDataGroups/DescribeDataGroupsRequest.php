<?php

namespace Sunaoka\Aws\Structures\Rds\DescribeDataGroups;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $DataGroupIdentifier
 * @property string|null $DBClusterIdentifier
 * @property list<Shapes\Filter>|null $Filters
 * @property int|null $MaxRecords
 * @property string|null $Marker
 */
class DescribeDataGroupsRequest extends Request
{
    /**
     * @param array{
     *     DataGroupIdentifier?: string|null,
     *     DBClusterIdentifier?: string|null,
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
