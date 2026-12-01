<?php

namespace Sunaoka\Aws\Structures\ECRPublic\DescribeImageScanFindings\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'FAILED'|'UNSUPPORTED_IMAGE'|'ACTIVE'|'COMPLETE'|'PENDING'|'SCAN_ELIGIBILITY_EXPIRED'|'FINDINGS_UNAVAILABLE'|null $status
 * @property string|null $description
 */
class ImageScanStatus extends Shape
{
    /**
     * @param array{
     *     status?: 'FAILED'|'UNSUPPORTED_IMAGE'|'ACTIVE'|'COMPLETE'|'PENDING'|'SCAN_ELIGIBILITY_EXPIRED'|'FINDINGS_UNAVAILABLE'|null,
     *     description?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
