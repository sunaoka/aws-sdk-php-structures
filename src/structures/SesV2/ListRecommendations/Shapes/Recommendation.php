<?php

namespace Sunaoka\Aws\Structures\SesV2\ListRecommendations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $ResourceArn
 * @property 'DKIM'|'DMARC'|'SPF'|'BIMI'|'COMPLAINT'|'BOUNCE'|'FEEDBACK_3P'|'IP_LISTING'|null $Type
 * @property string|null $Description
 * @property 'OPEN'|'FIXED'|'PENDING_REVIEW'|'ACCEPTED'|'REJECTED'|'MONITORING'|'REVERTED'|null $Status
 * @property \Aws\Api\DateTimeResult|null $CreatedTimestamp
 * @property \Aws\Api\DateTimeResult|null $LastUpdatedTimestamp
 * @property 'LOW'|'HIGH'|'NONE'|'MEDIUM'|'CRITICAL'|null $Impact
 * @property string|null $RecommendationId
 * @property string|null $Title
 * @property 'READINESS'|'DELIVERY'|'ENGAGEMENT'|null $Vital
 */
class Recommendation extends Shape
{
    /**
     * @param array{
     *     ResourceArn?: string|null,
     *     Type?: 'DKIM'|'DMARC'|'SPF'|'BIMI'|'COMPLAINT'|'BOUNCE'|'FEEDBACK_3P'|'IP_LISTING'|null,
     *     Description?: string|null,
     *     Status?: 'OPEN'|'FIXED'|'PENDING_REVIEW'|'ACCEPTED'|'REJECTED'|'MONITORING'|'REVERTED'|null,
     *     CreatedTimestamp?: \Aws\Api\DateTimeResult|null,
     *     LastUpdatedTimestamp?: \Aws\Api\DateTimeResult|null,
     *     Impact?: 'LOW'|'HIGH'|'NONE'|'MEDIUM'|'CRITICAL'|null,
     *     RecommendationId?: string|null,
     *     Title?: string|null,
     *     Vital?: 'READINESS'|'DELIVERY'|'ENGAGEMENT'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
