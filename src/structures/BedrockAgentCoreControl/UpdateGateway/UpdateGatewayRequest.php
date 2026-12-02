<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\UpdateGateway;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $gatewayIdentifier
 * @property string $name
 * @property string|null $description
 * @property string $roleArn
 * @property 'MCP'|null $protocolType
 * @property Shapes\GatewayProtocolConfiguration|null $protocolConfiguration
 * @property 'CUSTOM_JWT'|'AWS_IAM'|'NONE'|'AUTHENTICATE_ONLY' $authorizerType
 * @property Shapes\AuthorizerConfiguration|null $authorizerConfiguration
 * @property string|null $kmsKeyArn
 * @property Shapes\CustomTransformConfiguration|null $customTransformConfiguration
 * @property list<Shapes\GatewayInterceptorConfiguration>|null $interceptorConfigurations
 * @property Shapes\GatewayPolicyEngineConfiguration|null $policyEngineConfiguration
 * @property 'DEBUG'|null $exceptionLevel
 * @property Shapes\WafConfiguration|null $wafConfiguration
 * @property Shapes\DomainOverride|null $domainOverride
 * @property string|null $workloadIdentityTemplateArn
 */
class UpdateGatewayRequest extends Request
{
    /**
     * @param array{
     *     gatewayIdentifier: string,
     *     name: string,
     *     description?: string|null,
     *     roleArn: string,
     *     protocolType?: 'MCP'|null,
     *     protocolConfiguration?: Shapes\GatewayProtocolConfiguration|null,
     *     authorizerType: 'CUSTOM_JWT'|'AWS_IAM'|'NONE'|'AUTHENTICATE_ONLY',
     *     authorizerConfiguration?: Shapes\AuthorizerConfiguration|null,
     *     kmsKeyArn?: string|null,
     *     customTransformConfiguration?: Shapes\CustomTransformConfiguration|null,
     *     interceptorConfigurations?: list<Shapes\GatewayInterceptorConfiguration>|null,
     *     policyEngineConfiguration?: Shapes\GatewayPolicyEngineConfiguration|null,
     *     exceptionLevel?: 'DEBUG'|null,
     *     wafConfiguration?: Shapes\WafConfiguration|null,
     *     domainOverride?: Shapes\DomainOverride|null,
     *     workloadIdentityTemplateArn?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
