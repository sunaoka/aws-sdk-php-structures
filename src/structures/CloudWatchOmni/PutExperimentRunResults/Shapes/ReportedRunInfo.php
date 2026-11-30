<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\PutExperimentRunResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property ExperimentProducer $producer
 * @property ExperimentRule|null $rule
 * @property ControlSource|null $control
 * @property list<ExperimentEvaluator>|null $evaluators
 * @property TargetConfig|null $target
 * @property ExperimentRunDataset $dataset
 * @property array<string, string>|null $metadata
 * @property string|null $description
 * @property \Aws\Api\DateTimeResult|null $startedAt
 */
class ReportedRunInfo extends Shape
{
    /**
     * @param array{
     *     producer: ExperimentProducer,
     *     rule?: ExperimentRule|null,
     *     control?: ControlSource|null,
     *     evaluators?: list<ExperimentEvaluator>|null,
     *     target?: TargetConfig|null,
     *     dataset: ExperimentRunDataset,
     *     metadata?: array<string, string>|null,
     *     description?: string|null,
     *     startedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
