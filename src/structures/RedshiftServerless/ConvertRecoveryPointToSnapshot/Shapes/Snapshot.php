<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\ConvertRecoveryPointToSnapshot\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $namespaceName
 * @property string|null $namespaceArn
 * @property string|null $snapshotName
 * @property \Aws\Api\DateTimeResult|null $snapshotCreateTime
 * @property string|null $adminUsername
 * @property 'AVAILABLE'|'CREATING'|'DELETED'|'CANCELLED'|'FAILED'|'COPYING'|null $status
 * @property string|null $kmsKeyId
 * @property string|null $ownerAccount
 * @property double|null $totalBackupSizeInMegaBytes
 * @property double|null $actualIncrementalBackupSizeInMegaBytes
 * @property double|null $backupProgressInMegaBytes
 * @property double|null $currentBackupRateInMegaBytesPerSecond
 * @property int|null $estimatedSecondsToCompletion
 * @property int|null $elapsedTimeInSeconds
 * @property int|null $snapshotRetentionPeriod
 * @property int|null $snapshotRemainingDays
 * @property \Aws\Api\DateTimeResult|null $snapshotRetentionStartTime
 * @property string|null $snapshotArn
 * @property list<string>|null $accountsWithRestoreAccess
 * @property list<string>|null $accountsWithProvisionedRestoreAccess
 * @property string|null $adminPasswordSecretArn
 * @property string|null $adminPasswordSecretKmsKeyId
 */
class Snapshot extends Shape
{
    /**
     * @param array{
     *     namespaceName?: string|null,
     *     namespaceArn?: string|null,
     *     snapshotName?: string|null,
     *     snapshotCreateTime?: \Aws\Api\DateTimeResult|null,
     *     adminUsername?: string|null,
     *     status?: 'AVAILABLE'|'CREATING'|'DELETED'|'CANCELLED'|'FAILED'|'COPYING'|null,
     *     kmsKeyId?: string|null,
     *     ownerAccount?: string|null,
     *     totalBackupSizeInMegaBytes?: double|null,
     *     actualIncrementalBackupSizeInMegaBytes?: double|null,
     *     backupProgressInMegaBytes?: double|null,
     *     currentBackupRateInMegaBytesPerSecond?: double|null,
     *     estimatedSecondsToCompletion?: int|null,
     *     elapsedTimeInSeconds?: int|null,
     *     snapshotRetentionPeriod?: int|null,
     *     snapshotRemainingDays?: int|null,
     *     snapshotRetentionStartTime?: \Aws\Api\DateTimeResult|null,
     *     snapshotArn?: string|null,
     *     accountsWithRestoreAccess?: list<string>|null,
     *     accountsWithProvisionedRestoreAccess?: list<string>|null,
     *     adminPasswordSecretArn?: string|null,
     *     adminPasswordSecretKmsKeyId?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
