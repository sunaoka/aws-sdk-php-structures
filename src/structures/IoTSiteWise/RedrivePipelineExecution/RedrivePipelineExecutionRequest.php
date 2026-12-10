<?php

namespace Sunaoka\Aws\Structures\IoTSiteWise\RedrivePipelineExecution;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $workspaceName
 * @property string $pipelineName
 * @property string $pipelineExecutionId
 * @property list<string>|null $computeNodeNames
 * @property string|null $clientToken
 */
class RedrivePipelineExecutionRequest extends Request
{
    /**
     * @param array{
     *     workspaceName: string,
     *     pipelineName: string,
     *     pipelineExecutionId: string,
     *     computeNodeNames?: list<string>|null,
     *     clientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
