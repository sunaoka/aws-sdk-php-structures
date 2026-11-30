<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\DeleteWorkgroup\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $workgroupId
 * @property string|null $workgroupArn
 * @property string|null $workgroupName
 * @property string|null $namespaceName
 * @property int|null $baseCapacity
 * @property bool|null $enhancedVpcRouting
 * @property list<ConfigParameter>|null $configParameters
 * @property list<string>|null $securityGroupIds
 * @property list<string>|null $subnetIds
 * @property 'CREATING'|'AVAILABLE'|'MODIFYING'|'DELETING'|null $status
 * @property Endpoint|null $endpoint
 * @property bool|null $publiclyAccessible
 * @property \Aws\Api\DateTimeResult|null $creationDate
 * @property int|null $port
 * @property string|null $customDomainName
 * @property string|null $customDomainCertificateArn
 * @property \Aws\Api\DateTimeResult|null $customDomainCertificateExpiryTime
 * @property string|null $workgroupVersion
 * @property string|null $patchVersion
 * @property int|null $maxCapacity
 * @property list<string>|null $crossAccountVpcs
 * @property string|null $ipAddressType
 * @property PerformanceTarget|null $pricePerformanceTarget
 * @property string|null $trackName
 * @property string|null $pendingTrackName
 * @property bool|null $extraComputeForAutomaticOptimization
 */
class Workgroup extends Shape
{
    /**
     * @param array{
     *     workgroupId?: string|null,
     *     workgroupArn?: string|null,
     *     workgroupName?: string|null,
     *     namespaceName?: string|null,
     *     baseCapacity?: int|null,
     *     enhancedVpcRouting?: bool|null,
     *     configParameters?: list<ConfigParameter>|null,
     *     securityGroupIds?: list<string>|null,
     *     subnetIds?: list<string>|null,
     *     status?: 'CREATING'|'AVAILABLE'|'MODIFYING'|'DELETING'|null,
     *     endpoint?: Endpoint|null,
     *     publiclyAccessible?: bool|null,
     *     creationDate?: \Aws\Api\DateTimeResult|null,
     *     port?: int|null,
     *     customDomainName?: string|null,
     *     customDomainCertificateArn?: string|null,
     *     customDomainCertificateExpiryTime?: \Aws\Api\DateTimeResult|null,
     *     workgroupVersion?: string|null,
     *     patchVersion?: string|null,
     *     maxCapacity?: int|null,
     *     crossAccountVpcs?: list<string>|null,
     *     ipAddressType?: string|null,
     *     pricePerformanceTarget?: PerformanceTarget|null,
     *     trackName?: string|null,
     *     pendingTrackName?: string|null,
     *     extraComputeForAutomaticOptimization?: bool|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
