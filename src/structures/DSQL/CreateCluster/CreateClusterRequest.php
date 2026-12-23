<?php

namespace Sunaoka\Aws\Structures\DSQL\CreateCluster;

use Sunaoka\Aws\Structures\Request;

/**
 * @property bool|null $deletionProtectionEnabled
 * @property string|null $kmsEncryptionKey
 * @property array<string, string>|null $tags
 * @property string|null $clientToken
 * @property Shapes\MultiRegionProperties|null $multiRegionProperties
 * @property string|null $policy
 * @property int<0, 35>|null $recoveryPeriodInDays
 * @property Shapes\ClusterSource|null $source
 * @property list<Shapes\MetricGroupRequest>|null $metricGroups
 * @property bool|null $bypassPolicyLockoutSafetyCheck
 * @property string|null $ephemeral
 * @property list<string>|null $earlyAccess
 * @property list<Shapes\CreateClusterVersionEntry>|null $versions
 */
class CreateClusterRequest extends Request
{
    /**
     * @param array{
     *     deletionProtectionEnabled?: bool|null,
     *     kmsEncryptionKey?: string|null,
     *     tags?: array<string, string>|null,
     *     clientToken?: string|null,
     *     multiRegionProperties?: Shapes\MultiRegionProperties|null,
     *     policy?: string|null,
     *     recoveryPeriodInDays?: int<0, 35>|null,
     *     source?: Shapes\ClusterSource|null,
     *     metricGroups?: list<Shapes\MetricGroupRequest>|null,
     *     bypassPolicyLockoutSafetyCheck?: bool|null,
     *     ephemeral?: string|null,
     *     earlyAccess?: list<string>|null,
     *     versions?: list<Shapes\CreateClusterVersionEntry>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
