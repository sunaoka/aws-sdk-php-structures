<?php

namespace Sunaoka\Aws\Structures\Rds\DescribeDataGroupRestoreWindows;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $DataGroupIdentifier
 * @property string|null $DBClusterAutomatedBackupsArn
 * @property \Aws\Api\DateTimeResult|null $RestoreToTime
 * @property int|null $MaxRecords
 * @property string|null $Marker
 */
class DescribeDataGroupRestoreWindowsRequest extends Request
{
    /**
     * @param array{
     *     DataGroupIdentifier?: string|null,
     *     DBClusterAutomatedBackupsArn?: string|null,
     *     RestoreToTime?: \Aws\Api\DateTimeResult|null,
     *     MaxRecords?: int|null,
     *     Marker?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
