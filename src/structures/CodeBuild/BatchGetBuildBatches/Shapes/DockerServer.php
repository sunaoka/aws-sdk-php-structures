<?php

namespace Sunaoka\Aws\Structures\CodeBuild\BatchGetBuildBatches\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'BUILD_GENERAL1_SMALL'|'BUILD_GENERAL1_MEDIUM'|'BUILD_GENERAL1_LARGE'|'BUILD_GENERAL1_XLARGE'|'BUILD_GENERAL1_2XLARGE'|'BUILD_LAMBDA_1GB'|'BUILD_LAMBDA_2GB'|'BUILD_LAMBDA_4GB'|'BUILD_LAMBDA_8GB'|'BUILD_LAMBDA_10GB'|'ATTRIBUTE_BASED_COMPUTE'|'CUSTOM_INSTANCE_TYPE'|'BUILD_MICROVM_BASE_512MB'|'BUILD_MICROVM_BASE_1GB'|'BUILD_MICROVM_BASE_2GB'|'BUILD_MICROVM_BASE_4GB'|'BUILD_MICROVM_BASE_8GB' $computeType
 * @property list<string>|null $securityGroupIds
 * @property DockerServerStatus|null $status
 */
class DockerServer extends Shape
{
    /**
     * @param array{
     *     computeType: 'BUILD_GENERAL1_SMALL'|'BUILD_GENERAL1_MEDIUM'|'BUILD_GENERAL1_LARGE'|'BUILD_GENERAL1_XLARGE'|'BUILD_GENERAL1_2XLARGE'|'BUILD_LAMBDA_1GB'|'BUILD_LAMBDA_2GB'|'BUILD_LAMBDA_4GB'|'BUILD_LAMBDA_8GB'|'BUILD_LAMBDA_10GB'|'ATTRIBUTE_BASED_COMPUTE'|'CUSTOM_INSTANCE_TYPE'|'BUILD_MICROVM_BASE_512MB'|'BUILD_MICROVM_BASE_1GB'|'BUILD_MICROVM_BASE_2GB'|'BUILD_MICROVM_BASE_4GB'|'BUILD_MICROVM_BASE_8GB',
     *     securityGroupIds?: list<string>|null,
     *     status?: DockerServerStatus|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
