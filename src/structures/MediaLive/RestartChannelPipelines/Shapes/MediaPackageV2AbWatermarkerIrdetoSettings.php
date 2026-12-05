<?php

namespace Sunaoka\Aws\Structures\MediaLive\RestartChannelPipelines\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<OutputLocationRef>|null $AdditionalDestinationsAlternateDestinations
 * @property OutputLocationRef $AlternateDestination
 * @property AbWatermarkingCustomProfile|null $CustomProfile
 * @property string|null $License
 * @property int $OperatorId
 * @property int|null $PolyPeriod
 * @property 'CAMCORDING'|'CUSTOM'|'DEFAULT'|'HQ'|'MEZZANINE'|'ROBUST'|'VMASK' $Profile
 * @property 'ID_2048'|'ID_512'|null $WatermarkIdLength
 * @property AbWatermarkingVmaskProfile|null $VmaskProfile
 */
class MediaPackageV2AbWatermarkerIrdetoSettings extends Shape
{
    /**
     * @param array{
     *     AdditionalDestinationsAlternateDestinations?: list<OutputLocationRef>|null,
     *     AlternateDestination: OutputLocationRef,
     *     CustomProfile?: AbWatermarkingCustomProfile|null,
     *     License?: string|null,
     *     OperatorId: int,
     *     PolyPeriod?: int|null,
     *     Profile: 'CAMCORDING'|'CUSTOM'|'DEFAULT'|'HQ'|'MEZZANINE'|'ROBUST'|'VMASK',
     *     WatermarkIdLength?: 'ID_2048'|'ID_512'|null,
     *     VmaskProfile?: AbWatermarkingVmaskProfile|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
