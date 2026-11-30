<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'INCLUDED'|'TRIAL_SUGGESTED'|'NOT_INCLUDED' $status
 * @property 'REQUESTED'|'SEGMENT_DEFAULT'|null $statusSource
 * @property int<1, 365>|null $trialDays
 * @property double|null $freeUsers
 * @property double|null $conversion
 * @property Price|null $monthlyCost
 */
class FreeTierOutcome extends Shape
{
    /**
     * @param array{
     *     status: 'INCLUDED'|'TRIAL_SUGGESTED'|'NOT_INCLUDED',
     *     statusSource?: 'REQUESTED'|'SEGMENT_DEFAULT'|null,
     *     trialDays?: int<1, 365>|null,
     *     freeUsers?: double|null,
     *     conversion?: double|null,
     *     monthlyCost?: Price|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
