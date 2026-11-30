<?php

namespace Sunaoka\Aws\Structures\Acm\SearchInventory;

use Sunaoka\Aws\Structures\Request;

/**
 * @property Shapes\InventoryFilterStatement|null $Filter
 * @property 'NOT_AFTER'|'NOT_BEFORE'|'USAGE_COUNT'|'SUBJECT'|'HIGHEST_FINDING_SEVERITY'|null $SortBy
 * @property 'ASCENDING'|'DESCENDING'|null $SortOrder
 * @property int<1, 100>|null $MaxResults
 * @property string|null $NextToken
 */
class SearchInventoryRequest extends Request
{
    /**
     * @param array{
     *     Filter?: Shapes\InventoryFilterStatement|null,
     *     SortBy?: 'NOT_AFTER'|'NOT_BEFORE'|'USAGE_COUNT'|'SUBJECT'|'HIGHEST_FINDING_SEVERITY'|null,
     *     SortOrder?: 'ASCENDING'|'DESCENDING'|null,
     *     MaxResults?: int<1, 100>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
