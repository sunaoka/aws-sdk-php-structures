<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlan;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property string $planId
 * @property 'DRAFT'|'PUBLISHED'|null $stage
 * @property 'sandbox'|'live' $scope
 */
class GetPlanRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     planId: string,
     *     stage?: 'DRAFT'|'PUBLISHED'|null,
     *     scope: 'sandbox'|'live'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
