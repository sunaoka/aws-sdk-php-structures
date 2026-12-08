<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\GetBusinessPlanAttachment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $FileName
 * @property 'AWS'|'PARTNER' $Source
 * @property string|null $PlanItemId
 * @property int<1, 26214400>|null $SizeBytes
 * @property string|null $ContentType
 * @property \Aws\Api\DateTimeResult $CreatedAt
 */
class AttachmentDetail extends Shape
{
    /**
     * @param array{
     *     FileName: string,
     *     Source: 'AWS'|'PARTNER',
     *     PlanItemId?: string|null,
     *     SizeBytes?: int<1, 26214400>|null,
     *     ContentType?: string|null,
     *     CreatedAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
