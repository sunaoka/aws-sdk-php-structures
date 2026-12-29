<?php

namespace Sunaoka\Aws\Structures\MediaConvert\GetJobsQueryResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<CmafAdditionalManifest>|null $AdditionalManifests
 * @property string|null $BaseUrl
 * @property 'DISABLED'|'ENABLED'|null $ClientCache
 * @property 'RFC_6381'|'RFC_4281'|null $CodecSpecification
 * @property list<'CODEC'>|null $DashAdaptationSetGrouping
 * @property string|null $DashIFrameTrickPlayNameModifier
 * @property 'BASIC'|'COMPACT'|'DISTINCT'|'FULL'|null $DashManifestStyle
 * @property string|null $Destination
 * @property DestinationSettings|null $DestinationSettings
 * @property CmafEncryptionSettings|null $Encryption
 * @property 'DISABLED'|'BLACK'|'LAST_FRAME'|null $FinalSegmentFill
 * @property int<1, 2147483647>|null $FragmentLength
 * @property 'NONE'|'THUMBNAIL'|'THUMBNAIL_AND_FULLFRAME'|'ADVANCED'|'VARIANTS'|null $ImageBasedTrickPlay
 * @property CmafImageBasedTrickPlaySettings|null $ImageBasedTrickPlaySettings
 * @property list<CmafImageBasedTrickPlayVariant>|null $ImageBasedTrickPlayVariants
 * @property 'GZIP'|'NONE'|null $ManifestCompression
 * @property 'FLOATING_POINT'|'INTEGER'|null $ManifestDurationFormat
 * @property int<0, 2147483647>|null $MinBufferTime
 * @property double|null $MinFinalSegmentLength
 * @property 'AVERAGE'|'MAX'|null $MpdManifestBandwidthType
 * @property 'MAIN_PROFILE'|'ON_DEMAND_PROFILE'|null $MpdProfile
 * @property 'ZERO_BASED'|'MATCH_INITIAL_PTS'|null $PtsOffsetHandlingForBFrames
 * @property 'SINGLE_FILE'|'SEGMENTED_FILES'|null $SegmentControl
 * @property int<1, 2147483647>|null $SegmentLength
 * @property 'EXACT'|'GOP_MULTIPLE'|'MATCH'|null $SegmentLengthControl
 * @property 'INCLUDE'|'EXCLUDE'|null $StreamInfResolution
 * @property 'LEGACY'|'SPEC_COMPLIANT'|null $TargetDurationCompatibilityMode
 * @property 'SIGNED'|'UNSIGNED'|null $VideoCompositionOffsets
 * @property 'DISABLED'|'ENABLED'|null $WriteDashManifest
 * @property 'DISABLED'|'ENABLED'|null $WriteHlsManifest
 * @property 'ENABLED'|'DISABLED'|null $WriteSegmentTimelineInRepresentation
 */
class CmafGroupSettings extends Shape
{
    /**
     * @param array{
     *     AdditionalManifests?: list<CmafAdditionalManifest>|null,
     *     BaseUrl?: string|null,
     *     ClientCache?: 'DISABLED'|'ENABLED'|null,
     *     CodecSpecification?: 'RFC_6381'|'RFC_4281'|null,
     *     DashAdaptationSetGrouping?: list<'CODEC'>|null,
     *     DashIFrameTrickPlayNameModifier?: string|null,
     *     DashManifestStyle?: 'BASIC'|'COMPACT'|'DISTINCT'|'FULL'|null,
     *     Destination?: string|null,
     *     DestinationSettings?: DestinationSettings|null,
     *     Encryption?: CmafEncryptionSettings|null,
     *     FinalSegmentFill?: 'DISABLED'|'BLACK'|'LAST_FRAME'|null,
     *     FragmentLength?: int<1, 2147483647>|null,
     *     ImageBasedTrickPlay?: 'NONE'|'THUMBNAIL'|'THUMBNAIL_AND_FULLFRAME'|'ADVANCED'|'VARIANTS'|null,
     *     ImageBasedTrickPlaySettings?: CmafImageBasedTrickPlaySettings|null,
     *     ImageBasedTrickPlayVariants?: list<CmafImageBasedTrickPlayVariant>|null,
     *     ManifestCompression?: 'GZIP'|'NONE'|null,
     *     ManifestDurationFormat?: 'FLOATING_POINT'|'INTEGER'|null,
     *     MinBufferTime?: int<0, 2147483647>|null,
     *     MinFinalSegmentLength?: double|null,
     *     MpdManifestBandwidthType?: 'AVERAGE'|'MAX'|null,
     *     MpdProfile?: 'MAIN_PROFILE'|'ON_DEMAND_PROFILE'|null,
     *     PtsOffsetHandlingForBFrames?: 'ZERO_BASED'|'MATCH_INITIAL_PTS'|null,
     *     SegmentControl?: 'SINGLE_FILE'|'SEGMENTED_FILES'|null,
     *     SegmentLength?: int<1, 2147483647>|null,
     *     SegmentLengthControl?: 'EXACT'|'GOP_MULTIPLE'|'MATCH'|null,
     *     StreamInfResolution?: 'INCLUDE'|'EXCLUDE'|null,
     *     TargetDurationCompatibilityMode?: 'LEGACY'|'SPEC_COMPLIANT'|null,
     *     VideoCompositionOffsets?: 'SIGNED'|'UNSIGNED'|null,
     *     WriteDashManifest?: 'DISABLED'|'ENABLED'|null,
     *     WriteHlsManifest?: 'DISABLED'|'ENABLED'|null,
     *     WriteSegmentTimelineInRepresentation?: 'ENABLED'|'DISABLED'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
