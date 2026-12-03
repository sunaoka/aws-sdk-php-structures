<?php

namespace Sunaoka\Aws\Structures\Rds\RestoreDBClusterGroupToPointInTime\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property bool|null $CopyTagsToSnapshot
 * @property string|null $DBSubnetGroupName
 * @property bool|null $DeletionProtection
 * @property string|null $EngineLifecycleSupport
 * @property string|null $KmsKeyId
 * @property list<Tag>|null $Tags
 * @property list<TagSpecification>|null $TagSpecifications
 */
class MemberClusterProvisioningConfiguration extends Shape
{
    /**
     * @param array{
     *     CopyTagsToSnapshot?: bool|null,
     *     DBSubnetGroupName?: string|null,
     *     DeletionProtection?: bool|null,
     *     EngineLifecycleSupport?: string|null,
     *     KmsKeyId?: string|null,
     *     Tags?: list<Tag>|null,
     *     TagSpecifications?: list<TagSpecification>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
