<?php

namespace Sunaoka\Aws\Structures\SageMaker\UpdateTrainingPlan;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $TrainingPlanArn
 * @property list<'training-job'|'hyperpod-cluster'|'endpoint'|'studio-apps'> $TargetResources
 */
class UpdateTrainingPlanRequest extends Request
{
    /**
     * @param array{
     *     TrainingPlanArn: string,
     *     TargetResources: list<'training-job'|'hyperpod-cluster'|'endpoint'|'studio-apps'>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
