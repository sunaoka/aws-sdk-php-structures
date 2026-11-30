<?php

namespace Sunaoka\Aws\Structures\AppMonetization\CreatePlan\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $appId
 * @property string $planId
 * @property PlanDefinition $definition
 * @property 'DRAFT'|'PUBLISHED'|null $stage
 * @property \Aws\Api\DateTimeResult|null $createdAt
 * @property \Aws\Api\DateTimeResult|null $updatedAt
 * @property string|null $arn
 */
class Plan extends Shape
{
    /**
     * @param array{
     *     appId: string,
     *     planId: string,
     *     definition: PlanDefinition,
     *     stage?: 'DRAFT'|'PUBLISHED'|null,
     *     createdAt?: \Aws\Api\DateTimeResult|null,
     *     updatedAt?: \Aws\Api\DateTimeResult|null,
     *     arn?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
