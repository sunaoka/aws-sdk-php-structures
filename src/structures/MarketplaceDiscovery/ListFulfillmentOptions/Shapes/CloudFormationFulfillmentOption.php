<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\ListFulfillmentOptions\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $fulfillmentOptionId
 * @property string $fulfillmentOptionName
 * @property 'AMAZON_MACHINE_IMAGE'|'API'|'CLOUDFORMATION_TEMPLATE'|'CONTAINER'|'HELM'|'EKS_ADD_ON'|'EC2_IMAGE_BUILDER_COMPONENT'|'DATA_EXCHANGE'|'PROFESSIONAL_SERVICES'|'SAAS'|'SAGEMAKER_ALGORITHM'|'SAGEMAKER_MODEL'|'RTB_MODULE'|'ECR_PUBLIC'|'DATA_AS_A_SERVICE'|'AWS_VPC_SSE_CONNECT' $fulfillmentOptionType
 * @property string $fulfillmentOptionDisplayName
 * @property string|null $fulfillmentOptionVersion
 * @property string|null $releaseNotes
 * @property string|null $usageInstructions
 * @property \Aws\Api\DateTimeResult|null $availableFromTime
 * @property string|null $architectureDiagramUrl
 * @property string|null $deploymentTemplateUrl
 * @property string|null $shortDescription
 * @property string|null $longDescription
 */
class CloudFormationFulfillmentOption extends Shape
{
    /**
     * @param array{
     *     fulfillmentOptionId: string,
     *     fulfillmentOptionName: string,
     *     fulfillmentOptionType: 'AMAZON_MACHINE_IMAGE'|'API'|'CLOUDFORMATION_TEMPLATE'|'CONTAINER'|'HELM'|'EKS_ADD_ON'|'EC2_IMAGE_BUILDER_COMPONENT'|'DATA_EXCHANGE'|'PROFESSIONAL_SERVICES'|'SAAS'|'SAGEMAKER_ALGORITHM'|'SAGEMAKER_MODEL'|'RTB_MODULE'|'ECR_PUBLIC'|'DATA_AS_A_SERVICE'|'AWS_VPC_SSE_CONNECT',
     *     fulfillmentOptionDisplayName: string,
     *     fulfillmentOptionVersion?: string|null,
     *     releaseNotes?: string|null,
     *     usageInstructions?: string|null,
     *     availableFromTime?: \Aws\Api\DateTimeResult|null,
     *     architectureDiagramUrl?: string|null,
     *     deploymentTemplateUrl?: string|null,
     *     shortDescription?: string|null,
     *     longDescription?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
