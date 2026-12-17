<?php

namespace Sunaoka\Aws\Structures\SesV2\ListRecommendationEvents;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $RecommendationId
 * @property 'EVIDENCE'|'ACTION'|'OUTCOME'|null $Type
 * @property 'ASCENDING'|'DESCENDING'|null $SortOrder
 * @property string|null $NextToken
 * @property int|null $PageSize
 */
class ListRecommendationEventsRequest extends Request
{
    /**
     * @param array{
     *     RecommendationId: string,
     *     Type?: 'EVIDENCE'|'ACTION'|'OUTCOME'|null,
     *     SortOrder?: 'ASCENDING'|'DESCENDING'|null,
     *     NextToken?: string|null,
     *     PageSize?: int|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
