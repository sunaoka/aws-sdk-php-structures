<?php

namespace Sunaoka\Aws\Structures\DevOpsAgent\ListServices\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $serviceId
 * @property 'github'|'slack'|'azure'|'azuredevops'|'msteams'|'dynatrace'|'servicenow'|'pagerduty'|'gitlab'|'eventChannel'|'mcpservernewrelic'|'mcpservergrafana'|'mcpserverdatadog'|'mcpserver'|'mcpserversplunk'|'azureidentity'|'mcpserversigv4'|'remoteagent'|'remoteagentsigv4'|'agentspace' $serviceType
 * @property string|null $name
 * @property list<Document>|null $accessibleResources
 * @property AdditionalServiceDetails|null $additionalServiceDetails
 * @property string|null $kmsKeyArn
 * @property string|null $privateConnectionName
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 */
class RegisteredService extends Shape
{
    /**
     * @param array{
     *     serviceId: string,
     *     serviceType: 'github'|'slack'|'azure'|'azuredevops'|'msteams'|'dynatrace'|'servicenow'|'pagerduty'|'gitlab'|'eventChannel'|'mcpservernewrelic'|'mcpservergrafana'|'mcpserverdatadog'|'mcpserver'|'mcpserversplunk'|'azureidentity'|'mcpserversigv4'|'remoteagent'|'remoteagentsigv4'|'agentspace',
     *     name?: string|null,
     *     accessibleResources?: list<Document>|null,
     *     additionalServiceDetails?: AdditionalServiceDetails|null,
     *     kmsKeyArn?: string|null,
     *     privateConnectionName?: string|null,
     *     createdAt: \Aws\Api\DateTimeResult,
     *     updatedAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
