<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\CreateGateway;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $name
 * @property string|null $description
 * @property string|null $clientToken
 * @property string $roleArn
 * @property 'MCP'|null $protocolType
 * @property Shapes\GatewayProtocolConfiguration|null $protocolConfiguration
 * @property 'CUSTOM_JWT'|'AWS_IAM'|'NONE'|'AUTHENTICATE_ONLY' $authorizerType
 * @property Shapes\AuthorizerConfiguration|null $authorizerConfiguration
 * @property string|null $kmsKeyArn
 * @property list<Shapes\GatewayInterceptorConfiguration>|null $interceptorConfigurations
 * @property Shapes\GatewayPolicyEngineConfiguration|null $policyEngineConfiguration
 * @property 'DEBUG'|null $exceptionLevel
 * @property array<string, string>|null $tags
 * @property Shapes\DomainOverride|null $domainOverride
 * @property string|null $workloadIdentityTemplateArn
 */
class CreateGatewayRequest extends Request
{
    /**
     * @param array{
     *     name: string,
     *     description?: string|null,
     *     clientToken?: string|null,
     *     roleArn: string,
     *     protocolType?: 'MCP'|null,
     *     protocolConfiguration?: Shapes\GatewayProtocolConfiguration|null,
     *     authorizerType: 'CUSTOM_JWT'|'AWS_IAM'|'NONE'|'AUTHENTICATE_ONLY',
     *     authorizerConfiguration?: Shapes\AuthorizerConfiguration|null,
     *     kmsKeyArn?: string|null,
     *     interceptorConfigurations?: list<Shapes\GatewayInterceptorConfiguration>|null,
     *     policyEngineConfiguration?: Shapes\GatewayPolicyEngineConfiguration|null,
     *     exceptionLevel?: 'DEBUG'|null,
     *     tags?: array<string, string>|null,
     *     domainOverride?: Shapes\DomainOverride|null,
     *     workloadIdentityTemplateArn?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
