<?php

namespace Sunaoka\Aws\Structures\Rds\DescribeDBClusterSnapshotDataGroups;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $DBClusterSnapshotIdentifier
 * @property string|null $DataGroupIdentifier
 * @property int|null $MaxRecords
 * @property string|null $Marker
 */
class DescribeDBClusterSnapshotDataGroupsRequest extends Request
{
    /**
     * @param array{
     *     DBClusterSnapshotIdentifier?: string|null,
     *     DataGroupIdentifier?: string|null,
     *     MaxRecords?: int|null,
     *     Marker?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
