<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\StartExperimentRun;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $experimentId
 * @property string|null $clientToken
 * @property Shapes\ExperimentRule|null $rule
 * @property list<Shapes\ExperimentEvaluator> $evaluators
 * @property Shapes\TargetConfig $target
 * @property Shapes\ExperimentRunDataset $dataset
 * @property Shapes\ControlSource|null $control
 * @property array<string, string>|null $metadata
 * @property string|null $description
 */
class StartExperimentRunRequest extends Request
{
    /**
     * @param array{
     *     experimentId: string,
     *     clientToken?: string|null,
     *     rule?: Shapes\ExperimentRule|null,
     *     evaluators: list<Shapes\ExperimentEvaluator>,
     *     target: Shapes\TargetConfig,
     *     dataset: Shapes\ExperimentRunDataset,
     *     control?: Shapes\ControlSource|null,
     *     metadata?: array<string, string>|null,
     *     description?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
