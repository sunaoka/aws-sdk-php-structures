<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\RestoreFromSnapshot;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $namespaceName
 * @property string $workgroupName
 * @property string|null $snapshotName
 * @property string|null $snapshotArn
 * @property string|null $ownerAccount
 * @property bool|null $manageAdminPassword
 * @property string|null $adminPasswordSecretKmsKeyId
 * @property bool|null $maintainIntegration
 */
class RestoreFromSnapshotRequest extends Request
{
    /**
     * @param array{
     *     namespaceName: string,
     *     workgroupName: string,
     *     snapshotName?: string|null,
     *     snapshotArn?: string|null,
     *     ownerAccount?: string|null,
     *     manageAdminPassword?: bool|null,
     *     adminPasswordSecretKmsKeyId?: string|null,
     *     maintainIntegration?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
