<?php

namespace Sunaoka\Aws\Structures\DSQL\UpdateCluster;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $identifier
 * @property bool|null $deletionProtectionEnabled
 * @property string|null $kmsEncryptionKey
 * @property string|null $clientToken
 * @property Shapes\MultiRegionProperties|null $multiRegionProperties
 * @property int<0, 35>|null $recoveryPeriodInDays
 * @property list<Shapes\MetricGroupRequest>|null $metricGroups
 * @property list<Shapes\VersionEntryRequest>|null $versions
 */
class UpdateClusterRequest extends Request
{
    /**
     * @param array{
     *     identifier: string,
     *     deletionProtectionEnabled?: bool|null,
     *     kmsEncryptionKey?: string|null,
     *     clientToken?: string|null,
     *     multiRegionProperties?: Shapes\MultiRegionProperties|null,
     *     recoveryPeriodInDays?: int<0, 35>|null,
     *     metricGroups?: list<Shapes\MetricGroupRequest>|null,
     *     versions?: list<Shapes\VersionEntryRequest>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
