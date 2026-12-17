<?php

namespace Sunaoka\Aws\Structures\CodeBuild\CreateFleet;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $name
 * @property int $baseCapacity
 * @property 'WINDOWS_CONTAINER'|'LINUX_CONTAINER'|'LINUX_GPU_CONTAINER'|'ARM_CONTAINER'|'WINDOWS_SERVER_2019_CONTAINER'|'WINDOWS_SERVER_2022_CONTAINER'|'LINUX_LAMBDA_CONTAINER'|'ARM_LAMBDA_CONTAINER'|'LINUX_EC2'|'ARM_EC2'|'WINDOWS_EC2'|'MAC_ARM'|'ARM_LAMBDA_MICROVM' $environmentType
 * @property 'BUILD_GENERAL1_SMALL'|'BUILD_GENERAL1_MEDIUM'|'BUILD_GENERAL1_LARGE'|'BUILD_GENERAL1_XLARGE'|'BUILD_GENERAL1_2XLARGE'|'BUILD_LAMBDA_1GB'|'BUILD_LAMBDA_2GB'|'BUILD_LAMBDA_4GB'|'BUILD_LAMBDA_8GB'|'BUILD_LAMBDA_10GB'|'ATTRIBUTE_BASED_COMPUTE'|'CUSTOM_INSTANCE_TYPE'|'BUILD_MICROVM_BASE_512MB'|'BUILD_MICROVM_BASE_1GB'|'BUILD_MICROVM_BASE_2GB'|'BUILD_MICROVM_BASE_4GB'|'BUILD_MICROVM_BASE_8GB' $computeType
 * @property Shapes\ComputeConfiguration|null $computeConfiguration
 * @property Shapes\ScalingConfigurationInput|null $scalingConfiguration
 * @property 'QUEUE'|'ON_DEMAND'|null $overflowBehavior
 * @property Shapes\VpcConfig|null $vpcConfig
 * @property Shapes\ProxyConfiguration|null $proxyConfiguration
 * @property string|null $imageId
 * @property string|null $fleetServiceRole
 * @property list<Shapes\Tag>|null $tags
 */
class CreateFleetRequest extends Request
{
    /**
     * @param array{
     *     name: string,
     *     baseCapacity: int,
     *     environmentType: 'WINDOWS_CONTAINER'|'LINUX_CONTAINER'|'LINUX_GPU_CONTAINER'|'ARM_CONTAINER'|'WINDOWS_SERVER_2019_CONTAINER'|'WINDOWS_SERVER_2022_CONTAINER'|'LINUX_LAMBDA_CONTAINER'|'ARM_LAMBDA_CONTAINER'|'LINUX_EC2'|'ARM_EC2'|'WINDOWS_EC2'|'MAC_ARM'|'ARM_LAMBDA_MICROVM',
     *     computeType: 'BUILD_GENERAL1_SMALL'|'BUILD_GENERAL1_MEDIUM'|'BUILD_GENERAL1_LARGE'|'BUILD_GENERAL1_XLARGE'|'BUILD_GENERAL1_2XLARGE'|'BUILD_LAMBDA_1GB'|'BUILD_LAMBDA_2GB'|'BUILD_LAMBDA_4GB'|'BUILD_LAMBDA_8GB'|'BUILD_LAMBDA_10GB'|'ATTRIBUTE_BASED_COMPUTE'|'CUSTOM_INSTANCE_TYPE'|'BUILD_MICROVM_BASE_512MB'|'BUILD_MICROVM_BASE_1GB'|'BUILD_MICROVM_BASE_2GB'|'BUILD_MICROVM_BASE_4GB'|'BUILD_MICROVM_BASE_8GB',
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
