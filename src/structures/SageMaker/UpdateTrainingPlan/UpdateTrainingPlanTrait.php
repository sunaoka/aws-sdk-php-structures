<?php

namespace Sunaoka\Aws\Structures\SageMaker\UpdateTrainingPlan;

trait UpdateTrainingPlanTrait
{
    /**
     * @param UpdateTrainingPlanRequest $args
     * @return UpdateTrainingPlanResponse
     */
    public function updateTrainingPlan(UpdateTrainingPlanRequest $args)
    {
        $result = parent::updateTrainingPlan($args->toArray());
        return new UpdateTrainingPlanResponse($result->toArray());
    }
}
