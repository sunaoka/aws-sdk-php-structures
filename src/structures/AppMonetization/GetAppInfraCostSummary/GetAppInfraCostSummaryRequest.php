<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetAppInfraCostSummary;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property \Aws\Api\DateTimeResult $startedAt
 * @property \Aws\Api\DateTimeResult $endedAt
 * @property 'ESTIMATE'|'ACTUAL' $costType
 * @property 'SERVICE'|'USER'|'TIME'|null $groupBy
 * @property array<'SERVICE'|'USER'|'TIME', list<string>>|null $filterBy
 * @property 'sandbox'|'live' $scope
 */
class GetAppInfraCostSummaryRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     startedAt: \Aws\Api\DateTimeResult,
     *     endedAt: \Aws\Api\DateTimeResult,
     *     costType: 'ESTIMATE'|'ACTUAL',
     *     groupBy?: 'SERVICE'|'USER'|'TIME'|null,
     *     filterBy?: array<'SERVICE'|'USER'|'TIME', list<string>>|null,
     *     scope: 'sandbox'|'live'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
