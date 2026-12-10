<?php

namespace Sunaoka\Aws\Structures\IoTSiteWise\DeletePipelineExecutionArtifacts;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $workspaceName
 * @property string $pipelineName
 * @property string $pipelineExecutionId
 */
class DeletePipelineExecutionArtifactsRequest extends Request
{
    /**
     * @param array{
     *     workspaceName: string,
     *     pipelineName: string,
     *     pipelineExecutionId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
