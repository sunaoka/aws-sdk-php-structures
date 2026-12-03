<?php

namespace Sunaoka\Aws\Structures\Rds\DescribeDBClusterGroupAutomatedBackupMembers;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $DBClusterGroupIdentifier
 * @property string|null $DBClusterGroupResourceId
 * @property string|null $DBClusterResourceId
 * @property \Aws\Api\DateTimeResult|null $RestoreToTime
 * @property int<20, 100>|null $MaxRecords
 * @property string|null $Marker
 */
class DescribeDBClusterGroupAutomatedBackupMembersRequest extends Request
{
    /**
     * @param array{
     *     DBClusterGroupIdentifier?: string|null,
     *     DBClusterGroupResourceId?: string|null,
     *     DBClusterResourceId?: string|null,
     *     RestoreToTime?: \Aws\Api\DateTimeResult|null,
     *     MaxRecords?: int<20, 100>|null,
     *     Marker?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
