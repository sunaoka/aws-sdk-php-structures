<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\ListAnomalies\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $statusClass
 * @property string|null $statusCodeField
 */
class LogEvidenceDetails extends Shape
{
    /**
     * @param array{
     *     statusClass?: string|null,
     *     statusCodeField?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
