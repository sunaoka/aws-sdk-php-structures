<?php

namespace Sunaoka\Aws\Structures\DSQL\GetCluster;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $identifier
 * @property string $arn
 * @property 'CREATING'|'ACTIVE'|'IDLE'|'INACTIVE'|'UPDATING'|'DELETING'|'DELETED'|'FAILED'|'PENDING_SETUP'|'PENDING_DELETE' $status
 * @property \Aws\Api\DateTimeResult $creationTime
 * @property bool $deletionProtectionEnabled
 * @property \Aws\Api\DateTimeResult|null $deletionTime
 * @property Shapes\MultiRegionProperties|null $multiRegionProperties
 * @property array<string, string>|null $tags
 * @property Shapes\EncryptionDetails|null $encryptionDetails
 * @property string|null $endpoint
 * @property Shapes\RecoveryDetails|null $recoveryDetails
 * @property Shapes\ClusterSourceDetails|null $source
 * @property int<0, 100>|null $creationProgressPercent
 * @property Shapes\ClusterStatusReason|null $statusReason
 * @property list<Shapes\MetricGroupResponse>|null $metricGroups
 * @property list<Shapes\VersionEntryResponse>|null $versions
 * @property Shapes\EphemeralDetails|null $ephemeral
 * @property list<string>|null $earlyAccess
 */
class GetClusterResponse extends Response
{
}
