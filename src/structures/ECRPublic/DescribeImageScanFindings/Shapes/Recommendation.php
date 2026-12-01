<?php

namespace Sunaoka\Aws\Structures\ECRPublic\DescribeImageScanFindings\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $url
 * @property string|null $text
 */
class Recommendation extends Shape
{
    /**
     * @param array{
     *     url?: string|null,
     *     text?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
