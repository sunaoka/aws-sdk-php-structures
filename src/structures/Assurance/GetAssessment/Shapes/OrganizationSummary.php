<?php

namespace Sunaoka\Aws\Structures\Assurance\GetAssessment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<0, max>|null $totalAccounts
 * @property int<0, max>|null $evaluatedAccounts
 * @property int<0, max>|null $passedCount
 * @property int<0, max>|null $failedCount
 * @property int<0, max>|null $partiallyPassedCount
 * @property int<0, max>|null $notApplicableCount
 * @property int<0, max>|null $failedRunCount
 * @property list<AccountOutcome>|null $lowestScoringAccounts
 */
class OrganizationSummary extends Shape
{
    /**
     * @param array{
     *     totalAccounts?: int<0, max>|null,
     *     evaluatedAccounts?: int<0, max>|null,
     *     passedCount?: int<0, max>|null,
     *     failedCount?: int<0, max>|null,
     *     partiallyPassedCount?: int<0, max>|null,
     *     notApplicableCount?: int<0, max>|null,
     *     failedRunCount?: int<0, max>|null,
     *     lowestScoringAccounts?: list<AccountOutcome>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
