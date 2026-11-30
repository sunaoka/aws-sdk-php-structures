<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\UpdateExperiment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $executionRoleArn
 * @property string $resultsLogGroup
 * @property list<string>|null $traceLogGroups
 * @property bool|null $collectTraceStats
 */
class DatasetExperimentConfig extends Shape
{
    /**
     * @param array{
     *     executionRoleArn: string,
     *     resultsLogGroup: string,
     *     traceLogGroups?: list<string>|null,
     *     collectTraceStats?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
