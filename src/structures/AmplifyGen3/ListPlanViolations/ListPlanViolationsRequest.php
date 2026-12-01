<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListPlanViolations;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'BASIC'|'PRO' $TargetPlan
 * @property int<1, 50>|null $MaxResults
 * @property string|null $NextToken
 */
class ListPlanViolationsRequest extends Request
{
    /**
     * @param array{
     *     TargetPlan: 'BASIC'|'PRO',
     *     MaxResults?: int<1, 50>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
