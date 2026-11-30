<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetAppSubscriptionSummary;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property 'STATUS'|'PLAN'|null $groupBy
 * @property array<'STATUS'|'PLAN', list<string>>|null $filterBy
 * @property 'sandbox'|'live' $scope
 */
class GetAppSubscriptionSummaryRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     groupBy?: 'STATUS'|'PLAN'|null,
     *     filterBy?: array<'STATUS'|'PLAN', list<string>>|null,
     *     scope: 'sandbox'|'live'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
