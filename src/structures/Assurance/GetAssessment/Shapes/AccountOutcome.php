<?php

namespace Sunaoka\Aws\Structures\Assurance\GetAssessment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $accountId
 * @property float|null $outcomePercentage
 * @property string|null $findingsSummary
 */
class AccountOutcome extends Shape
{
    /**
     * @param array{
     *     accountId?: string|null,
     *     outcomePercentage?: float|null,
     *     findingsSummary?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
