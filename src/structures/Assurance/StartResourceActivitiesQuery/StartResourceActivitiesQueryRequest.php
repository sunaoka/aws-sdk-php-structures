<?php

namespace Sunaoka\Aws\Structures\Assurance\StartResourceActivitiesQuery;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $project
 * @property string $actorArn
 * @property \Aws\Api\DateTimeResult|null $startTime
 * @property \Aws\Api\DateTimeResult|null $endTime
 * @property list<'ACTION'|'RESOURCE'|'SESSION'>|null $aggregationLevels
 * @property list<Shapes\ResourceActivitiesFilter>|null $filters
 */
class StartResourceActivitiesQueryRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     project: string,
     *     actorArn: string,
     *     startTime?: \Aws\Api\DateTimeResult|null,
     *     endTime?: \Aws\Api\DateTimeResult|null,
     *     aggregationLevels?: list<'ACTION'|'RESOURCE'|'SESSION'>|null,
     *     filters?: list<Shapes\ResourceActivitiesFilter>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
