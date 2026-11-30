<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CreateExperiment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $experimentId
 * @property string $experimentArn
 * @property string|null $name
 * @property string|null $description
 * @property ExperimentTarget $target
 * @property 'DATASET' $experimentType
 * @property ExperimentConfig $experimentConfig
 * @property int $runCount
 * @property int $targetRunCount
 * @property ExperimentRunSummary|null $latestRun
 * @property string|null $baselineRunId
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 */
class ExperimentDetails extends Shape
{
    /**
     * @param array{
     *     experimentId: string,
     *     experimentArn: string,
     *     name?: string|null,
     *     description?: string|null,
     *     target: ExperimentTarget,
     *     experimentType: 'DATASET',
     *     experimentConfig: ExperimentConfig,
     *     runCount: int,
     *     targetRunCount: int,
     *     latestRun?: ExperimentRunSummary|null,
     *     baselineRunId?: string|null,
     *     createdAt: \Aws\Api\DateTimeResult,
     *     updatedAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
