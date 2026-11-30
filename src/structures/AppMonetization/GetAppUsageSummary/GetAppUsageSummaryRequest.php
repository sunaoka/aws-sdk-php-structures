<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetAppUsageSummary;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property \Aws\Api\DateTimeResult $startedAt
 * @property \Aws\Api\DateTimeResult $endedAt
 * @property 'METRIC'|'USER'|'TIME'|null $groupBy
 * @property array<'METRIC'|'USER'|'TIME', list<string>>|null $filterBy
 * @property 'sandbox'|'live' $scope
 */
class GetAppUsageSummaryRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     startedAt: \Aws\Api\DateTimeResult,
     *     endedAt: \Aws\Api\DateTimeResult,
     *     groupBy?: 'METRIC'|'USER'|'TIME'|null,
     *     filterBy?: array<'METRIC'|'USER'|'TIME', list<string>>|null,
     *     scope: 'sandbox'|'live'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
