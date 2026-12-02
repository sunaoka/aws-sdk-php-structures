<?php

namespace Sunaoka\Aws\Structures\Assurance\ListAssessmentOutcomes;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $project
 * @property string $framework
 * @property string $frameworkVersion
 * @property string|null $controlId
 * @property string|null $resourceIdentifier
 * @property 'FRAMEWORK'|'CONTROL'|null $aggregationLevel
 * @property \Aws\Api\DateTimeResult|null $startTime
 * @property \Aws\Api\DateTimeResult|null $endTime
 * @property 'ONE_HOUR'|'ONE_DAY'|null $period
 * @property 'LAST'|'MAX'|'MIN'|'AVG'|null $statistic
 * @property int<1, 1000>|null $maxResults
 * @property string|null $nextToken
 */
class ListAssessmentOutcomesRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     project: string,
     *     framework: string,
     *     frameworkVersion: string,
     *     controlId?: string|null,
     *     resourceIdentifier?: string|null,
     *     aggregationLevel?: 'FRAMEWORK'|'CONTROL'|null,
     *     startTime?: \Aws\Api\DateTimeResult|null,
     *     endTime?: \Aws\Api\DateTimeResult|null,
     *     period?: 'ONE_HOUR'|'ONE_DAY'|null,
     *     statistic?: 'LAST'|'MAX'|'MIN'|'AVG'|null,
     *     maxResults?: int<1, 1000>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
