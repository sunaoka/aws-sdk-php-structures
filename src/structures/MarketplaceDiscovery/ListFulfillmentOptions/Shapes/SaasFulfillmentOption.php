<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\ListFulfillmentOptions\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $fulfillmentOptionId
 * @property 'AMAZON_MACHINE_IMAGE'|'API'|'CLOUDFORMATION_TEMPLATE'|'CONTAINER'|'HELM'|'EKS_ADD_ON'|'EC2_IMAGE_BUILDER_COMPONENT'|'DATA_EXCHANGE'|'PROFESSIONAL_SERVICES'|'SAAS'|'SAGEMAKER_ALGORITHM'|'SAGEMAKER_MODEL'|'RTB_MODULE'|'ECR_PUBLIC'|'DATA_AS_A_SERVICE'|'AWS_VPC_SSE_CONNECT' $fulfillmentOptionType
 * @property string $fulfillmentOptionDisplayName
 * @property string|null $fulfillmentUrl
 * @property string|null $usageInstructions
 * @property \Aws\Api\DateTimeResult|null $availableFromTime
 * @property string|null $launchUrl
 * @property 'ENABLED'|'DISABLED' $quickLaunch
 * @property list<SaasDeploymentTemplate> $deploymentTemplates
 */
class SaasFulfillmentOption extends Shape
{
    /**
     * @param array{
     *     fulfillmentOptionId: string,
     *     fulfillmentOptionType: 'AMAZON_MACHINE_IMAGE'|'API'|'CLOUDFORMATION_TEMPLATE'|'CONTAINER'|'HELM'|'EKS_ADD_ON'|'EC2_IMAGE_BUILDER_COMPONENT'|'DATA_EXCHANGE'|'PROFESSIONAL_SERVICES'|'SAAS'|'SAGEMAKER_ALGORITHM'|'SAGEMAKER_MODEL'|'RTB_MODULE'|'ECR_PUBLIC'|'DATA_AS_A_SERVICE'|'AWS_VPC_SSE_CONNECT',
     *     fulfillmentOptionDisplayName: string,
     *     fulfillmentUrl?: string|null,
     *     usageInstructions?: string|null,
     *     availableFromTime?: \Aws\Api\DateTimeResult|null,
     *     launchUrl?: string|null,
     *     quickLaunch: 'ENABLED'|'DISABLED',
     *     deploymentTemplates: list<SaasDeploymentTemplate>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
