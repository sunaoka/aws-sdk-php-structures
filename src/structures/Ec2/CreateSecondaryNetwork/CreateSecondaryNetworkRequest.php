<?php

namespace Sunaoka\Aws\Structures\Ec2\CreateSecondaryNetwork;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 * @property bool|null $DryRun
 * @property string|null $Ipv4CidrBlock
 * @property 'rdma'|'virtual-edge' $NetworkType
 * @property 'access'|null $VlanMode
 * @property list<Shapes\TagSpecification>|null $TagSpecifications
 * @property string|null $AvailabilityZone
 * @property string|null $AvailabilityZoneId
 * @property int|null $DefaultNativeVlan
 */
class CreateSecondaryNetworkRequest extends Request
{
    /**
     * @param array{
     *     ClientToken?: string|null,
     *     DryRun?: bool|null,
     *     Ipv4CidrBlock?: string|null,
     *     NetworkType: 'rdma'|'virtual-edge',
     *     VlanMode?: 'access'|null,
     *     TagSpecifications?: list<Shapes\TagSpecification>|null,
     *     AvailabilityZone?: string|null,
     *     AvailabilityZoneId?: string|null,
     *     DefaultNativeVlan?: int|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
