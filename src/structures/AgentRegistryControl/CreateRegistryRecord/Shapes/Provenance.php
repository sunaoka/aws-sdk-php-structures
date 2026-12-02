<?php

namespace Sunaoka\Aws\Structures\AgentRegistryControl\CreateRegistryRecord\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'DETECTED_FROM' $relation
 * @property string $sourceId
 * @property 'AWS::BedrockAgentCore::Runtime'|'AWS::BedrockAgentCore::Gateway'|'AWS::QuickSight::Agent'|'AWS::DevOpsAgent::AgentSpace'|'AWS::EKS::Deployment'|null $sourceType
 * @property SourceDetails|null $sourceDetails
 */
class Provenance extends Shape
{
    /**
     * @param array{
     *     relation: 'DETECTED_FROM',
     *     sourceId: string,
     *     sourceType?: 'AWS::BedrockAgentCore::Runtime'|'AWS::BedrockAgentCore::Gateway'|'AWS::QuickSight::Agent'|'AWS::DevOpsAgent::AgentSpace'|'AWS::EKS::Deployment'|null,
     *     sourceDetails?: SourceDetails|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
