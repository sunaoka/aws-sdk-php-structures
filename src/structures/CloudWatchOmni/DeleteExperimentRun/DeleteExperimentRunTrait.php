<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\DeleteExperimentRun;

trait DeleteExperimentRunTrait
{
    /**
     * @param DeleteExperimentRunRequest $args
     * @return DeleteExperimentRunResponse
     */
    public function deleteExperimentRun(DeleteExperimentRunRequest $args)
    {
        $result = parent::deleteExperimentRun($args->toArray());
        return new DeleteExperimentRunResponse($result->toArray());
    }
}
