<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\UpdateAgentRuntime;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $agentRuntimeId
 * @property Shapes\AgentRuntimeArtifact $agentRuntimeArtifact
 * @property string $roleArn
 * @property Shapes\NetworkConfiguration|null $networkConfiguration
 * @property string|null $description
 * @property Shapes\AuthorizerConfiguration|null $authorizerConfiguration
 * @property Shapes\RequestHeaderConfiguration|null $requestHeaderConfiguration
 * @property Shapes\ProtocolConfiguration|null $protocolConfiguration
 * @property Shapes\LifecycleConfiguration|null $lifecycleConfiguration
 * @property Shapes\RuntimeHooksConfiguration|null $hooksConfiguration
 * @property Shapes\RuntimeMetadataConfiguration|null $metadataConfiguration
 * @property array<string, string>|null $environmentVariables
 * @property list<Shapes\FilesystemConfiguration>|null $filesystemConfigurations
 * @property Shapes\CapacityProviderConfiguration|null $capacityProviderConfiguration
 * @property string|null $platformVersion
 * @property list<Shapes\AllowedPort>|null $allowedPorts
 * @property list<Shapes\ResourceConfiguration>|null $resourceConfigurations
 * @property string|null $clientToken
 * @property list<Shapes\CpuConfiguration>|null $cpuConfigurations
 * @property string|null $workloadIdentityTemplateArn
 */
class UpdateAgentRuntimeRequest extends Request
{
    /**
     * @param array{
     *     agentRuntimeId: string,
     *     agentRuntimeArtifact: Shapes\AgentRuntimeArtifact,
     *     roleArn: string,
     *     networkConfiguration?: Shapes\NetworkConfiguration|null,
     *     description?: string|null,
     *     authorizerConfiguration?: Shapes\AuthorizerConfiguration|null,
     *     requestHeaderConfiguration?: Shapes\RequestHeaderConfiguration|null,
     *     protocolConfiguration?: Shapes\ProtocolConfiguration|null,
     *     lifecycleConfiguration?: Shapes\LifecycleConfiguration|null,
     *     hooksConfiguration?: Shapes\RuntimeHooksConfiguration|null,
     *     metadataConfiguration?: Shapes\RuntimeMetadataConfiguration|null,
     *     environmentVariables?: array<string, string>|null,
     *     filesystemConfigurations?: list<Shapes\FilesystemConfiguration>|null,
     *     capacityProviderConfiguration?: Shapes\CapacityProviderConfiguration|null,
     *     platformVersion?: string|null,
     *     allowedPorts?: list<Shapes\AllowedPort>|null,
     *     resourceConfigurations?: list<Shapes\ResourceConfiguration>|null,
     *     clientToken?: string|null,
     *     cpuConfigurations?: list<Shapes\CpuConfiguration>|null,
     *     workloadIdentityTemplateArn?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
