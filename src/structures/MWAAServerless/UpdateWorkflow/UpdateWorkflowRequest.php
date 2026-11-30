<?php

namespace Sunaoka\Aws\Structures\MWAAServerless\UpdateWorkflow;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkflowArn
 * @property Shapes\DefinitionS3Location $DefinitionS3Location
 * @property Shapes\Code|null $Code
 * @property string $RoleArn
 * @property string|null $Description
 * @property Shapes\LoggingConfiguration|null $LoggingConfiguration
 * @property int|null $EngineVersion
 * @property Shapes\NetworkConfiguration|null $NetworkConfiguration
 * @property Shapes\Environment|null $Environment
 * @property string|null $TriggerMode
 * @property 'EXECUTION_ROLE'|'ORIGIN_IDENTITY'|null $OnBehalfOf
 */
class UpdateWorkflowRequest extends Request
{
    /**
     * @param array{
     *     WorkflowArn: string,
     *     DefinitionS3Location: Shapes\DefinitionS3Location,
     *     Code?: Shapes\Code|null,
     *     RoleArn: string,
     *     Description?: string|null,
     *     LoggingConfiguration?: Shapes\LoggingConfiguration|null,
     *     EngineVersion?: int|null,
     *     NetworkConfiguration?: Shapes\NetworkConfiguration|null,
     *     Environment?: Shapes\Environment|null,
     *     TriggerMode?: string|null,
     *     OnBehalfOf?: 'EXECUTION_ROLE'|'ORIGIN_IDENTITY'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
