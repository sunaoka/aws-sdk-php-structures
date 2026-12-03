<?php

namespace Sunaoka\Aws\Structures\Rds\DescribeDataGroups\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $DBClusterIdentifier
 * @property string|null $TargetDBClusterIdentifier
 * @property string|null $DataGroupName
 * @property string|null $DataGroupIdentifier
 * @property string|null $DataGroupArn
 * @property string|null $KmsKeyId
 * @property array<string, string>|null $AdditionalEncryptionContext
 * @property 'creating'|'create-failed'|'active'|'inaccessible-encryption-credentials'|'preparing-for-move'|'cancelling-move'|'ready-to-move'|'move-in-progress'|'deleting'|'restoring'|'modifying'|null $Status
 * @property string|null $Endpoint
 * @property string|null $ReaderEndpoint
 * @property string|null $HostedZoneId
 * @property list<Tag>|null $TagList
 * @property \Aws\Api\DateTimeResult|null $DataGroupCreateTime
 * @property 'none'|'sse-kms'|'sse-rds'|null $StorageEncryptionType
 */
class DataGroup extends Shape
{
    /**
     * @param array{
     *     DBClusterIdentifier?: string|null,
     *     TargetDBClusterIdentifier?: string|null,
     *     DataGroupName?: string|null,
     *     DataGroupIdentifier?: string|null,
     *     DataGroupArn?: string|null,
     *     KmsKeyId?: string|null,
     *     AdditionalEncryptionContext?: array<string, string>|null,
     *     Status?: 'creating'|'create-failed'|'active'|'inaccessible-encryption-credentials'|'preparing-for-move'|'cancelling-move'|'ready-to-move'|'move-in-progress'|'deleting'|'restoring'|'modifying'|null,
     *     Endpoint?: string|null,
     *     ReaderEndpoint?: string|null,
     *     HostedZoneId?: string|null,
     *     TagList?: list<Tag>|null,
     *     DataGroupCreateTime?: \Aws\Api\DateTimeResult|null,
     *     StorageEncryptionType?: 'none'|'sse-kms'|'sse-rds'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
