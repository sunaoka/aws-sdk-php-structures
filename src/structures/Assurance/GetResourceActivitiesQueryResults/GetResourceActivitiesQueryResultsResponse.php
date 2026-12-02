<?php

namespace Sunaoka\Aws\Structures\Assurance\GetResourceActivitiesQueryResults;

use Sunaoka\Aws\Structures\Response;

/**
 * @property 'RUNNING'|'COMPLETE'|'FAILED'|'EXPIRED' $status
 * @property list<Shapes\ResourceActivitiesEntry>|null $entries
 * @property string|null $nextToken
 */
class GetResourceActivitiesQueryResultsResponse extends Response
{
}
