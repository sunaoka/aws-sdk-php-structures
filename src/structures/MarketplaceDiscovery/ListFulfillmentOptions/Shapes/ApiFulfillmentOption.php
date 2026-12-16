<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\ListFulfillmentOptions\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $fulfillmentOptionId
 * @property 'AMAZON_MACHINE_IMAGE'|'API'|'CLOUDFORMATION_TEMPLATE'|'CONTAINER'|'HELM'|'EKS_ADD_ON'|'EC2_IMAGE_BUILDER_COMPONENT'|'DATA_EXCHANGE'|'PROFESSIONAL_SERVICES'|'SAAS'|'SAGEMAKER_ALGORITHM'|'SAGEMAKER_MODEL'|'RTB_MODULE'|'ECR_PUBLIC'|'DATA_AS_A_SERVICE'|'AWS_VPC_SSE_CONNECT' $fulfillmentOptionType
 * @property string $fulfillmentOptionDisplayName
 * @property string|null $usageInstructions
 * @property list<AwsSupportedService> $awsSupportedServices
 * @property \Aws\Api\DateTimeResult|null $availableFromTime
 * @property 'AGENT'|'GUARDRAIL'|'KNOWLEDGE_BASE'|'MCP_SERVER'|'OTHER'|null $apiType
 * @property 'ENABLED'|'DISABLED'|null $quickLaunch
 * @property list<ApiEndpoint> $endpoints
 * @property list<ApiAccessConfiguration> $accessModels
 */
class ApiFulfillmentOption extends Shape
{
    /**
     * @param array{
     *     fulfillmentOptionId: string,
     *     fulfillmentOptionType: 'AMAZON_MACHINE_IMAGE'|'API'|'CLOUDFORMATION_TEMPLATE'|'CONTAINER'|'HELM'|'EKS_ADD_ON'|'EC2_IMAGE_BUILDER_COMPONENT'|'DATA_EXCHANGE'|'PROFESSIONAL_SERVICES'|'SAAS'|'SAGEMAKER_ALGORITHM'|'SAGEMAKER_MODEL'|'RTB_MODULE'|'ECR_PUBLIC'|'DATA_AS_A_SERVICE'|'AWS_VPC_SSE_CONNECT',
     *     fulfillmentOptionDisplayName: string,
     *     usageInstructions?: string|null,
     *     awsSupportedServices: list<AwsSupportedService>,
     *     availableFromTime?: \Aws\Api\DateTimeResult|null,
     *     apiType?: 'AGENT'|'GUARDRAIL'|'KNOWLEDGE_BASE'|'MCP_SERVER'|'OTHER'|null,
     *     quickLaunch?: 'ENABLED'|'DISABLED'|null,
     *     endpoints: list<ApiEndpoint>,
     *     accessModels: list<ApiAccessConfiguration>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
