<?php

namespace Sunaoka\Aws\Structures\IoTSiteWise\DeletePipelineExecutionArtifacts;

trait DeletePipelineExecutionArtifactsTrait
{
    /**
     * @param DeletePipelineExecutionArtifactsRequest $args
     * @return DeletePipelineExecutionArtifactsResponse
     */
    public function deletePipelineExecutionArtifacts(DeletePipelineExecutionArtifactsRequest $args)
    {
        $result = parent::deletePipelineExecutionArtifacts($args->toArray());
        return new DeletePipelineExecutionArtifactsResponse($result->toArray());
    }
}
