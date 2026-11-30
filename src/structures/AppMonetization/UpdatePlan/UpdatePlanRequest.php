<?php

namespace Sunaoka\Aws\Structures\AppMonetization\UpdatePlan;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property string $planId
 * @property Shapes\PlanDefinition $definition
 */
class UpdatePlanRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     planId: string,
     *     definition: Shapes\PlanDefinition
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
