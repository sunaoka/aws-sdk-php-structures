<?php

namespace Sunaoka\Aws\Structures\Acm\SearchInventory;

use Sunaoka\Aws\Structures\Response;

/**
 * @property list<Shapes\InventoryCertificate> $Certificates
 * @property string|null $NextToken
 * @property int $TotalCount
 * @property 'EXACT'|'AT_LEAST' $TotalCountRelation
 */
class SearchInventoryResponse extends Response
{
}
