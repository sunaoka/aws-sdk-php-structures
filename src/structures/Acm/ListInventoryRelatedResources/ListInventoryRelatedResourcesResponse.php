<?php

namespace Sunaoka\Aws\Structures\Acm\ListInventoryRelatedResources;

use Sunaoka\Aws\Structures\Response;

/**
 * @property list<Shapes\InventoryRelatedResource> $RelatedResources
 * @property string|null $NextToken
 * @property int $TotalCount
 * @property 'EXACT'|'AT_LEAST' $TotalCountRelation
 */
class ListInventoryRelatedResourcesResponse extends Response
{
}
