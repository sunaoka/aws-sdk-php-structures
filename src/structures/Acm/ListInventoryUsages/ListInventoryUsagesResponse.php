<?php

namespace Sunaoka\Aws\Structures\Acm\ListInventoryUsages;

use Sunaoka\Aws\Structures\Response;

/**
 * @property list<Shapes\InventoryUsage> $Usages
 * @property string|null $NextToken
 * @property int $TotalCount
 * @property 'EXACT'|'AT_LEAST' $TotalCountRelation
 */
class ListInventoryUsagesResponse extends Response
{
}
