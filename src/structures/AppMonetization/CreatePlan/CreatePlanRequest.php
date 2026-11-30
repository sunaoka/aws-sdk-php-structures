<?php

namespace Sunaoka\Aws\Structures\AppMonetization\CreatePlan;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property Shapes\PlanDefinition $definition
 * @property string|null $clientToken
 * @property array<string, string>|null $tags
 */
class CreatePlanRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     definition: Shapes\PlanDefinition,
     *     clientToken?: string|null,
     *     tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
