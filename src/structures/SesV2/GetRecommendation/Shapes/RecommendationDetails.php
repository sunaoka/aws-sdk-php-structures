<?php

namespace Sunaoka\Aws\Structures\SesV2\GetRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $RecommendationId
 * @property string|null $Title
 * @property string|null $ResourceArn
 * @property 'DKIM'|'DMARC'|'SPF'|'BIMI'|'COMPLAINT'|'BOUNCE'|'FEEDBACK_3P'|'IP_LISTING'|null $Type
 * @property string|null $Description
 * @property 'OPEN'|'FIXED'|'PENDING_REVIEW'|'ACCEPTED'|'REJECTED'|'MONITORING'|'REVERTED' $Status
 * @property 'LOW'|'HIGH'|'NONE'|'MEDIUM'|'CRITICAL'|null $Impact
 * @property 'READINESS'|'DELIVERY'|'ENGAGEMENT'|null $Vital
 * @property string|null $SuccessCondition
 * @property \Aws\Api\DateTimeResult|null $CreatedTimestamp
 * @property \Aws\Api\DateTimeResult|null $LastUpdatedTimestamp
 * @property RecommendationAction|null $Action
 */
class RecommendationDetails extends Shape
{
    /**
     * @param array{
     *     RecommendationId: string,
     *     Title?: string|null,
     *     ResourceArn?: string|null,
     *     Type?: 'DKIM'|'DMARC'|'SPF'|'BIMI'|'COMPLAINT'|'BOUNCE'|'FEEDBACK_3P'|'IP_LISTING'|null,
     *     Description?: string|null,
     *     Status: 'OPEN'|'FIXED'|'PENDING_REVIEW'|'ACCEPTED'|'REJECTED'|'MONITORING'|'REVERTED',
     *     Impact?: 'LOW'|'HIGH'|'NONE'|'MEDIUM'|'CRITICAL'|null,
     *     Vital?: 'READINESS'|'DELIVERY'|'ENGAGEMENT'|null,
     *     SuccessCondition?: string|null,
     *     CreatedTimestamp?: \Aws\Api\DateTimeResult|null,
     *     LastUpdatedTimestamp?: \Aws\Api\DateTimeResult|null,
     *     Action?: RecommendationAction|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
