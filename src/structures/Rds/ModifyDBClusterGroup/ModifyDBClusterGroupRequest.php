<?php

namespace Sunaoka\Aws\Structures\Rds\ModifyDBClusterGroup;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DBClusterGroupIdentifier
 * @property string|null $PreferredMaintenanceWindow
 * @property string|null $PreferredBackupWindow
 * @property int|null $BackupRetentionPeriod
 * @property bool|null $CopyTagsToSnapshot
 * @property bool|null $DeletionProtection
 * @property bool|null $EnableRouting
 * @property Shapes\RoutingEndpointConfiguration|null $RoutingEndpointConfiguration
 * @property string|null $EngineVersion
 * @property bool|null $ApplyImmediately
 * @property string|null $AdminUsername
 * @property string|null $AdminUserPassword
 */
class ModifyDBClusterGroupRequest extends Request
{
    /**
     * @param array{
     *     DBClusterGroupIdentifier: string,
     *     PreferredMaintenanceWindow?: string|null,
     *     PreferredBackupWindow?: string|null,
     *     BackupRetentionPeriod?: int|null,
     *     CopyTagsToSnapshot?: bool|null,
     *     DeletionProtection?: bool|null,
     *     EnableRouting?: bool|null,
     *     RoutingEndpointConfiguration?: Shapes\RoutingEndpointConfiguration|null,
     *     EngineVersion?: string|null,
     *     ApplyImmediately?: bool|null,
     *     AdminUsername?: string|null,
     *     AdminUserPassword?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
