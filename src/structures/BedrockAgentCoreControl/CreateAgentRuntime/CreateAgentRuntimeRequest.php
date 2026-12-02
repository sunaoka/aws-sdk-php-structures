<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\CreateAgentRuntime;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $agentRuntimeName
 * @property Shapes\AgentRuntimeArtifact $agentRuntimeArtifact
 * @property string $roleArn
 * @property Shapes\NetworkConfiguration|null $networkConfiguration
 * @property string|null $clientToken
 * @property string|null $description
 * @property Shapes\AuthorizerConfiguration|null $authorizerConfiguration
 * @property Shapes\RequestHeaderConfiguration|null $requestHeaderConfiguration
 * @property Shapes\ProtocolConfiguration|null $protocolConfiguration
 * @property Shapes\LifecycleConfiguration|null $lifecycleConfiguration
 * @property Shapes\RuntimeHooksConfiguration|null $hooksConfiguration
 * @property array<string, string>|null $environmentVariables
 * @property list<Shapes\FilesystemConfiguration>|null $filesystemConfigurations
 * @property Shapes\CapacityProviderConfiguration|null $capacityProviderConfiguration
 * @property list<Shapes\CpuConfiguration>|null $cpuConfigurations
 * @property array<string, string>|null $tags
 * @property string|null $platformVersion
 * @property list<Shapes\AllowedPort>|null $allowedPorts
 * @property list<Shapes\ResourceConfiguration>|null $resourceConfigurations
 * @property string|null $workloadIdentityTemplateArn
 */
class CreateAgentRuntimeRequest extends Request
{
    /**
     * @param array{
     *     agentRuntimeName: string,
     *     agentRuntimeArtifact: Shapes\AgentRuntimeArtifact,
     *     roleArn: string,
     *     networkConfiguration?: Shapes\NetworkConfiguration|null,
     *     clientToken?: string|null,
     *     description?: string|null,
     *     authorizerConfiguration?: Shapes\AuthorizerConfiguration|null,
     *     requestHeaderConfiguration?: Shapes\RequestHeaderConfiguration|null,
     *     protocolConfiguration?: Shapes\ProtocolConfiguration|null,
     *     lifecycleConfiguration?: Shapes\LifecycleConfiguration|null,
     *     hooksConfiguration?: Shapes\RuntimeHooksConfiguration|null,
     *     environmentVariables?: array<string, string>|null,
     *     filesystemConfigurations?: list<Shapes\FilesystemConfiguration>|null,
     *     capacityProviderConfiguration?: Shapes\CapacityProviderConfiguration|null,
     *     cpuConfigurations?: list<Shapes\CpuConfiguration>|null,
     *     tags?: array<string, string>|null,
     *     platformVersion?: string|null,
     *     allowedPorts?: list<Shapes\AllowedPort>|null,
     *     resourceConfigurations?: list<Shapes\ResourceConfiguration>|null,
     *     workloadIdentityTemplateArn?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
