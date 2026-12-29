<?php

namespace Sunaoka\Aws\Structures\MediaConvert\GetJobsQueryResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'NO_COPY'|'COPY_FROM_VIDEO'|null $AfdSignaling
 * @property MxfAs10ProfileSettings|null $As10ProfileSettings
 * @property 'D_10'|'XDCAM'|'OP1A'|'XAVC'|'XDCAM_RDD9'|'AS10'|null $Profile
 * @property 'AUTO'|'AES3'|null $UncompressedAudioWrapping
 * @property MxfXavcProfileSettings|null $XavcProfileSettings
 */
class MxfSettings extends Shape
{
    /**
     * @param array{
     *     AfdSignaling?: 'NO_COPY'|'COPY_FROM_VIDEO'|null,
     *     As10ProfileSettings?: MxfAs10ProfileSettings|null,
     *     Profile?: 'D_10'|'XDCAM'|'OP1A'|'XAVC'|'XDCAM_RDD9'|'AS10'|null,
     *     UncompressedAudioWrapping?: 'AUTO'|'AES3'|null,
     *     XavcProfileSettings?: MxfXavcProfileSettings|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
