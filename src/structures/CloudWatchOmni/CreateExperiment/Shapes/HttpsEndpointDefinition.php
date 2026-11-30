<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CreateExperiment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $baseUrl
 */
class HttpsEndpointDefinition extends Shape
{
    /**
     * @param array{baseUrl: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
