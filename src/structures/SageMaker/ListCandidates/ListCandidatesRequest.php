<?php

namespace Sunaoka\Aws\Structures\SageMaker\ListCandidates;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $LeaderboardArn
 * @property Shapes\LeaderboardCandidateFilters|null $Filters
 * @property 'CREATION_TIME'|'METRIC'|null $SortBy
 * @property Shapes\LeaderboardSortMetric|null $SortMetric
 * @property 'ASCENDING'|'DESCENDING'|null $SortOrder
 * @property int<1, 100>|null $MaxResults
 * @property string|null $NextToken
 */
class ListCandidatesRequest extends Request
{
    /**
     * @param array{
     *     LeaderboardArn: string,
     *     Filters?: Shapes\LeaderboardCandidateFilters|null,
     *     SortBy?: 'CREATION_TIME'|'METRIC'|null,
     *     SortMetric?: Shapes\LeaderboardSortMetric|null,
     *     SortOrder?: 'ASCENDING'|'DESCENDING'|null,
     *     MaxResults?: int<1, 100>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
