<?php

namespace Sunaoka\Aws\Structures\Rds\DescribeDBClusterGroupSnapshots;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $DBClusterGroupIdentifier
 * @property string|null $DBClusterGroupSnapshotIdentifier
 * @property 'manual'|'automated'|'awsbackup'|null $SnapshotType
 * @property int|null $MaxRecords
 * @property string|null $Marker
 * @property list<Shapes\Filter>|null $Filters
 */
class DescribeDBClusterGroupSnapshotsRequest extends Request
{
    /**
     * @param array{
     *     DBClusterGroupIdentifier?: string|null,
     *     DBClusterGroupSnapshotIdentifier?: string|null,
     *     SnapshotType?: 'manual'|'automated'|'awsbackup'|null,
     *     MaxRecords?: int|null,
     *     Marker?: string|null,
     *     Filters?: list<Shapes\Filter>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
