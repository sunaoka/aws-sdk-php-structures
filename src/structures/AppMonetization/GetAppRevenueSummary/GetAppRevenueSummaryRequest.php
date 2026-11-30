<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetAppRevenueSummary;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property string|null $period
 * @property 'PLAN'|null $groupBy
 * @property array<'PLAN', list<string>>|null $filterBy
 * @property 'sandbox'|'live' $scope
 */
class GetAppRevenueSummaryRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     period?: string|null,
     *     groupBy?: 'PLAN'|null,
     *     filterBy?: array<'PLAN', list<string>>|null,
     *     scope: 'sandbox'|'live'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
