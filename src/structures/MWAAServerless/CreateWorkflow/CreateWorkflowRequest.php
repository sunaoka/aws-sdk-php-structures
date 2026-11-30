<?php

namespace Sunaoka\Aws\Structures\MWAAServerless\CreateWorkflow;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Name
 * @property string|null $ClientToken
 * @property Shapes\DefinitionS3Location $DefinitionS3Location
 * @property Shapes\Code|null $Code
 * @property string $RoleArn
 * @property string|null $Description
 * @property Shapes\EncryptionConfiguration|null $EncryptionConfiguration
 * @property Shapes\LoggingConfiguration|null $LoggingConfiguration
 * @property int|null $EngineVersion
 * @property Shapes\NetworkConfiguration|null $NetworkConfiguration
 * @property Shapes\Environment|null $Environment
 * @property array<string, string>|null $Tags
 * @property string|null $TriggerMode
 * @property 'EXECUTION_ROLE'|'ORIGIN_IDENTITY'|null $OnBehalfOf
 */
class CreateWorkflowRequest extends Request
{
    /**
     * @param array{
     *     Name: string,
     *     ClientToken?: string|null,
     *     DefinitionS3Location: Shapes\DefinitionS3Location,
     *     Code?: Shapes\Code|null,
     *     RoleArn: string,
     *     Description?: string|null,
     *     EncryptionConfiguration?: Shapes\EncryptionConfiguration|null,
     *     LoggingConfiguration?: Shapes\LoggingConfiguration|null,
     *     EngineVersion?: int|null,
     *     NetworkConfiguration?: Shapes\NetworkConfiguration|null,
     *     Environment?: Shapes\Environment|null,
     *     Tags?: array<string, string>|null,
     *     TriggerMode?: string|null,
     *     OnBehalfOf?: 'EXECUTION_ROLE'|'ORIGIN_IDENTITY'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
