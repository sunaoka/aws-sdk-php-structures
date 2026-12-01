<?php

namespace Sunaoka\Aws\Structures\ECRPublic\DescribeImageScanFindings\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property ContainerImageDetails|null $containerImage
 */
class ResourceDetails extends Shape
{
    /**
     * @param array{containerImage?: ContainerImageDetails|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
