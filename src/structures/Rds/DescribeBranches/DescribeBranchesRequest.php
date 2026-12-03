<?php

namespace Sunaoka\Aws\Structures\Rds\DescribeBranches;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $BranchName
 * @property string|null $DBClusterIdentifier
 * @property list<Shapes\Filter>|null $Filters
 * @property string|null $Marker
 * @property int<20, 100>|null $MaxRecords
 */
class DescribeBranchesRequest extends Request
{
    /**
     * @param array{
     *     BranchName?: string|null,
     *     DBClusterIdentifier?: string|null,
     *     Filters?: list<Shapes\Filter>|null,
     *     Marker?: string|null,
     *     MaxRecords?: int<20, 100>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
