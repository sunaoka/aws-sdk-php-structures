<?php

namespace Sunaoka\Aws\Structures\IoTSiteWise\DescribePipelineExecution\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<0, 168> $failedExecutionRetentionInHours
 */
class ArtifactsPersistenceConfiguration extends Shape
{
    /**
     * @param array{failedExecutionRetentionInHours: int<0, 168>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
