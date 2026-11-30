<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CompleteExperimentRun;

trait CompleteExperimentRunTrait
{
    /**
     * @param CompleteExperimentRunRequest $args
     * @return CompleteExperimentRunResponse
     */
    public function completeExperimentRun(CompleteExperimentRunRequest $args)
    {
        $result = parent::completeExperimentRun($args->toArray());
        return new CompleteExperimentRunResponse($result->toArray());
    }
}
