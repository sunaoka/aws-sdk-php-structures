<?php

namespace Sunaoka\Aws\Structures\Rds\RestoreDBClusterGroupToPointInTime\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $SourceDBClusterResourceId
 * @property string|null $DBClusterIdentifier
 * @property MemberClusterProvisioningConfiguration|null $ProvisioningConfiguration
 */
class MemberClusterOverride extends Shape
{
    /**
     * @param array{
     *     SourceDBClusterResourceId: string,
     *     DBClusterIdentifier?: string|null,
     *     ProvisioningConfiguration?: MemberClusterProvisioningConfiguration|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
