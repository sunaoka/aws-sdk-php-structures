<?php

namespace Sunaoka\Aws\Structures\IoTSiteWise\RedrivePipelineExecution;

trait RedrivePipelineExecutionTrait
{
    /**
     * @param RedrivePipelineExecutionRequest $args
     * @return RedrivePipelineExecutionResponse
     */
    public function redrivePipelineExecution(RedrivePipelineExecutionRequest $args)
    {
        $result = parent::redrivePipelineExecution($args->toArray());
        return new RedrivePipelineExecutionResponse($result->toArray());
    }
}
