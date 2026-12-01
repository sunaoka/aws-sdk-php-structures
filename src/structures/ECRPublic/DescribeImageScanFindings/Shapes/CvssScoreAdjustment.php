<?php

namespace Sunaoka\Aws\Structures\ECRPublic\DescribeImageScanFindings\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $metric
 * @property string|null $reason
 */
class CvssScoreAdjustment extends Shape
{
    /**
     * @param array{
     *     metric?: string|null,
     *     reason?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
