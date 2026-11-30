<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetApplianceSizingRecommendation;

use Sunaoka\Aws\Structures\Request;

/**
 * @property list<Shapes\SizingWorkload> $Workloads
 * @property int<1, 5> $ProjectionYears
 * @property int<1, 2>|null $NodeFaultTolerance
 * @property 'EC2'|'VMWARE' $NodeType
 */
class GetApplianceSizingRecommendationRequest extends Request
{
    /**
     * @param array{
     *     Workloads: list<Shapes\SizingWorkload>,
     *     ProjectionYears: int<1, 5>,
     *     NodeFaultTolerance?: int<1, 2>|null,
     *     NodeType: 'EC2'|'VMWARE'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
