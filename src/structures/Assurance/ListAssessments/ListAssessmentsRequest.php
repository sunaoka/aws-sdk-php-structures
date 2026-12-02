<?php

namespace Sunaoka\Aws\Structures\Assurance\ListAssessments;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $project
 * @property list<Shapes\AssessmentFilter>|null $filters
 * @property int<1, 1000>|null $maxResults
 * @property string|null $nextToken
 */
class ListAssessmentsRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     project: string,
     *     filters?: list<Shapes\AssessmentFilter>|null,
     *     maxResults?: int<1, 1000>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
