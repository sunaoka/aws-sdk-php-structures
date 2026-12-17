<?php

namespace Sunaoka\Aws\Structures\CodeBuild\UpdateFleet;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $arn
 * @property int|null $baseCapacity
 * @property 'WINDOWS_CONTAINER'|'LINUX_CONTAINER'|'LINUX_GPU_CONTAINER'|'ARM_CONTAINER'|'WINDOWS_SERVER_2019_CONTAINER'|'WINDOWS_SERVER_2022_CONTAINER'|'LINUX_LAMBDA_CONTAINER'|'ARM_LAMBDA_CONTAINER'|'LINUX_EC2'|'ARM_EC2'|'WINDOWS_EC2'|'MAC_ARM'|'ARM_LAMBDA_MICROVM'|null $environmentType
 * @property 'BUILD_GENERAL1_SMALL'|'BUILD_GENERAL1_MEDIUM'|'BUILD_GENERAL1_LARGE'|'BUILD_GENERAL1_XLARGE'|'BUILD_GENERAL1_2XLARGE'|'BUILD_LAMBDA_1GB'|'BUILD_LAMBDA_2GB'|'BUILD_LAMBDA_4GB'|'BUILD_LAMBDA_8GB'|'BUILD_LAMBDA_10GB'|'ATTRIBUTE_BASED_COMPUTE'|'CUSTOM_INSTANCE_TYPE'|'BUILD_MICROVM_BASE_512MB'|'BUILD_MICROVM_BASE_1GB'|'BUILD_MICROVM_BASE_2GB'|'BUILD_MICROVM_BASE_4GB'|'BUILD_MICROVM_BASE_8GB'|null $computeType
 * @property Shapes\ComputeConfiguration|null $computeConfiguration
 * @property Shapes\ScalingConfigurationInput|null $scalingConfiguration
 * @property 'QUEUE'|'ON_DEMAND'|null $overflowBehavior
 * @property Shapes\VpcConfig|null $vpcConfig
 * @property Shapes\ProxyConfiguration|null $proxyConfiguration
 * @property string|null $imageId
 * @property string|null $fleetServiceRole
 * @property list<Shapes\Tag>|null $tags
 */
class UpdateFleetRequest extends Request
{
    /**
     * @param array{
     *     arn: string,
     *     baseCapacity?: int|null,
     *     environmentType?: 'WINDOWS_CONTAINER'|'LINUX_CONTAINER'|'LINUX_GPU_CONTAINER'|'ARM_CONTAINER'|'WINDOWS_SERVER_2019_CONTAINER'|'WINDOWS_SERVER_2022_CONTAINER'|'LINUX_LAMBDA_CONTAINER'|'ARM_LAMBDA_CONTAINER'|'LINUX_EC2'|'ARM_EC2'|'WINDOWS_EC2'|'MAC_ARM'|'ARM_LAMBDA_MICROVM'|null,
     *     computeType?: 'BUILD_GENERAL1_SMALL'|'BUILD_GENERAL1_MEDIUM'|'BUILD_GENERAL1_LARGE'|'BUILD_GENERAL1_XLARGE'|'BUILD_GENERAL1_2XLARGE'|'BUILD_LAMBDA_1GB'|'BUILD_LAMBDA_2GB'|'BUILD_LAMBDA_4GB'|'BUILD_LAMBDA_8GB'|'BUILD_LAMBDA_10GB'|'ATTRIBUTE_BASED_COMPUTE'|'CUSTOM_INSTANCE_TYPE'|'BUILD_MICROVM_BASE_512MB'|'BUILD_MICROVM_BASE_1GB'|'BUILD_MICROVM_BASE_2GB'|'BUILD_MICROVM_BASE_4GB'|'BUILD_MICROVM_BASE_8GB'|null,
     *     computeConfiguration?: Shapes\ComputeConfiguration|null,
     *     scalingConfiguration?: Shapes\ScalingConfigurationInput|null,
     *     overflowBehavior?: 'QUEUE'|'ON_DEMAND'|null,
     *     vpcConfig?: Shapes\VpcConfig|null,
     *     proxyConfiguration?: Shapes\ProxyConfiguration|null,
     *     imageId?: string|null,
     *     fleetServiceRole?: string|null,
     *     tags?: list<Shapes\Tag>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
