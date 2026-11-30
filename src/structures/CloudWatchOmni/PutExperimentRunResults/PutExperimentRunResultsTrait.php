<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\PutExperimentRunResults;

trait PutExperimentRunResultsTrait
{
    /**
     * @param PutExperimentRunResultsRequest $args
     * @return PutExperimentRunResultsResponse
     */
    public function putExperimentRunResults(PutExperimentRunResultsRequest $args)
    {
        $result = parent::putExperimentRunResults($args->toArray());
        return new PutExperimentRunResultsResponse($result->toArray());
    }
}
