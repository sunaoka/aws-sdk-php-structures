<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\ListAnomalies\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property LogEvidenceDetails|null $log
 * @property MetricEvidenceDetails|null $metric
 * @property TraceEvidenceDetails|null $trace
 */
class EvidenceDetails extends Shape
{
    /**
     * @param array{
     *     log?: LogEvidenceDetails|null,
     *     metric?: MetricEvidenceDetails|null,
     *     trace?: TraceEvidenceDetails|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
