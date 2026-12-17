<?php

namespace Sunaoka\Aws\Structures\CodeBuild\BatchGetBuildBatches\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'WINDOWS_CONTAINER'|'LINUX_CONTAINER'|'LINUX_GPU_CONTAINER'|'ARM_CONTAINER'|'WINDOWS_SERVER_2019_CONTAINER'|'WINDOWS_SERVER_2022_CONTAINER'|'LINUX_LAMBDA_CONTAINER'|'ARM_LAMBDA_CONTAINER'|'LINUX_EC2'|'ARM_EC2'|'WINDOWS_EC2'|'MAC_ARM'|'ARM_LAMBDA_MICROVM' $type
 * @property string $image
 * @property 'BUILD_GENERAL1_SMALL'|'BUILD_GENERAL1_MEDIUM'|'BUILD_GENERAL1_LARGE'|'BUILD_GENERAL1_XLARGE'|'BUILD_GENERAL1_2XLARGE'|'BUILD_LAMBDA_1GB'|'BUILD_LAMBDA_2GB'|'BUILD_LAMBDA_4GB'|'BUILD_LAMBDA_8GB'|'BUILD_LAMBDA_10GB'|'ATTRIBUTE_BASED_COMPUTE'|'CUSTOM_INSTANCE_TYPE'|'BUILD_MICROVM_BASE_512MB'|'BUILD_MICROVM_BASE_1GB'|'BUILD_MICROVM_BASE_2GB'|'BUILD_MICROVM_BASE_4GB'|'BUILD_MICROVM_BASE_8GB' $computeType
 * @property ComputeConfiguration|null $computeConfiguration
 * @property ProjectFleet|null $fleet
 * @property list<EnvironmentVariable>|null $environmentVariables
 * @property bool|null $privilegedMode
 * @property string|null $certificate
 * @property RegistryCredential|null $registryCredential
 * @property 'CODEBUILD'|'SERVICE_ROLE'|null $imagePullCredentialsType
 * @property DockerServer|null $dockerServer
 * @property 'LINUX_KERNEL_4'|'LINUX_KERNEL_6'|'LINUX_KERNEL_LATEST'|null $hostKernel
 */
class ProjectEnvironment extends Shape
{
    /**
     * @param array{
     *     type: 'WINDOWS_CONTAINER'|'LINUX_CONTAINER'|'LINUX_GPU_CONTAINER'|'ARM_CONTAINER'|'WINDOWS_SERVER_2019_CONTAINER'|'WINDOWS_SERVER_2022_CONTAINER'|'LINUX_LAMBDA_CONTAINER'|'ARM_LAMBDA_CONTAINER'|'LINUX_EC2'|'ARM_EC2'|'WINDOWS_EC2'|'MAC_ARM'|'ARM_LAMBDA_MICROVM',
     *     image: string,
     *     computeType: 'BUILD_GENERAL1_SMALL'|'BUILD_GENERAL1_MEDIUM'|'BUILD_GENERAL1_LARGE'|'BUILD_GENERAL1_XLARGE'|'BUILD_GENERAL1_2XLARGE'|'BUILD_LAMBDA_1GB'|'BUILD_LAMBDA_2GB'|'BUILD_LAMBDA_4GB'|'BUILD_LAMBDA_8GB'|'BUILD_LAMBDA_10GB'|'ATTRIBUTE_BASED_COMPUTE'|'CUSTOM_INSTANCE_TYPE'|'BUILD_MICROVM_BASE_512MB'|'BUILD_MICROVM_BASE_1GB'|'BUILD_MICROVM_BASE_2GB'|'BUILD_MICROVM_BASE_4GB'|'BUILD_MICROVM_BASE_8GB',
     *     computeConfiguration?: ComputeConfiguration|null,
     *     fleet?: ProjectFleet|null,
     *     environmentVariables?: list<EnvironmentVariable>|null,
     *     privilegedMode?: bool|null,
     *     certificate?: string|null,
     *     registryCredential?: RegistryCredential|null,
     *     imagePullCredentialsType?: 'CODEBUILD'|'SERVICE_ROLE'|null,
     *     dockerServer?: DockerServer|null,
     *     hostKernel?: 'LINUX_KERNEL_4'|'LINUX_KERNEL_6'|'LINUX_KERNEL_LATEST'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
