<?php

namespace Sunaoka\Aws\Structures\SesV2\GetRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Description
 * @property 'SES_MANAGED'|'CUSTOMER_MANAGED' $ActionType
 * @property 'PENDING'|'IN_PROGRESS'|'SUCCESS'|'FAILED' $Status
 * @property 'REVERSIBLE'|'NOT_REVERSIBLE'|null $Reversibility
 */
class RecommendationAction extends Shape
{
    /**
     * @param array{
     *     Description: string,
     *     ActionType: 'SES_MANAGED'|'CUSTOMER_MANAGED',
     *     Status: 'PENDING'|'IN_PROGRESS'|'SUCCESS'|'FAILED',
     *     Reversibility?: 'REVERSIBLE'|'NOT_REVERSIBLE'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
