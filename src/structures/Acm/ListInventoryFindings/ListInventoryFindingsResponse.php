<?php

namespace Sunaoka\Aws\Structures\Acm\ListInventoryFindings;

use Sunaoka\Aws\Structures\Response;

/**
 * @property list<Shapes\InventoryFinding> $Findings
 * @property 'CRITICAL'|'HIGH'|'MEDIUM'|'LOW'|'INFORMATIONAL'|'HEALTHY'|'NOT_APPLICABLE'|'NOT_EVALUATED' $HighestFindingSeverity
 * @property string|null $NextToken
 * @property int $TotalCount
 * @property 'EXACT'|'AT_LEAST' $TotalCountRelation
 */
class ListInventoryFindingsResponse extends Response
{
}
