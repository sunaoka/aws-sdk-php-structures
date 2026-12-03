<?php

namespace Sunaoka\Aws\Structures\Rds\DescribeDBClusterGroupAutomatedBackups;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $DBClusterGroupIdentifier
 * @property string|null $DBClusterGroupResourceId
 * @property list<Shapes\Filter>|null $Filters
 * @property int<20, 100>|null $MaxRecords
 * @property string|null $Marker
 */
class DescribeDBClusterGroupAutomatedBackupsRequest extends Request
{
    /**
     * @param array{
     *     DBClusterGroupIdentifier?: string|null,
     *     DBClusterGroupResourceId?: string|null,
     *     Filters?: list<Shapes\Filter>|null,
     *     MaxRecords?: int<20, 100>|null,
     *     Marker?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
