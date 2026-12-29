<?php

namespace Sunaoka\Aws\Structures\MediaLive\RestartChannelPipelines\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property double|null $Bitrate
 * @property double|null $DialogueEnhancementMaxGain
 * @property 'AUTO'|'FILM_LIGHT'|'FILM_STANDARD'|'MUSIC_LIGHT'|'MUSIC_STANDARD'|'NONE'|'SPEECH'|null $DynamicRangeCompressionFlatPanelTv
 * @property 'AUTO'|'FILM_LIGHT'|'FILM_STANDARD'|'MUSIC_LIGHT'|'MUSIC_STANDARD'|'NONE'|'SPEECH'|null $DynamicRangeCompressionHomeTheater
 * @property 'AUTO'|'FILM_LIGHT'|'FILM_STANDARD'|'MUSIC_LIGHT'|'MUSIC_STANDARD'|'NONE'|'SPEECH'|null $DynamicRangeCompressionPortableHeadphones
 * @property 'AUTO'|'FILM_LIGHT'|'FILM_STANDARD'|'MUSIC_LIGHT'|'MUSIC_STANDARD'|'NONE'|'SPEECH'|null $DynamicRangeCompressionPortableSpeakers
 * @property 'AUTO'|'GAIN_0_0'|'GAIN_MINUS_12_0'|'GAIN_MINUS_1_5'|'GAIN_MINUS_3_0'|'GAIN_MINUS_4_5'|'GAIN_MINUS_6_0'|'GAIN_MINUS_9_0'|'GAIN_MINUS_INF'|null $HeightDownmixGain
 * @property 'AUTO'|'FRONT'|'FRONT_AND_SURROUND'|'SURROUND'|null $HeightDownmixTarget
 * @property 'AUTO'|'LEVEL_0_0'|'LEVEL_MINUS_1_5'|'LEVEL_MINUS_3_0'|'LEVEL_MINUS_4_5'|'LEVEL_MINUS_6_0'|'LEVEL_PLUS_1_5'|'LEVEL_PLUS_3_0'|null $LoRoCenterMixLevel
 * @property 'AUTO'|'LEVEL_0_0'|'LEVEL_MINUS_1_5'|'LEVEL_MINUS_3_0'|'LEVEL_MINUS_4_5'|'LEVEL_MINUS_6_0'|'LEVEL_MINUS_INF'|null $LoRoSurroundMixLevel
 * @property 'AUTO'|'LEVEL_0_0'|'LEVEL_MINUS_1_5'|'LEVEL_MINUS_3_0'|'LEVEL_MINUS_4_5'|'LEVEL_MINUS_6_0'|'LEVEL_PLUS_1_5'|'LEVEL_PLUS_3_0'|null $LtRtCenterMixLevel
 * @property 'AUTO'|'LEVEL_0_0'|'LEVEL_MINUS_1_5'|'LEVEL_MINUS_3_0'|'LEVEL_MINUS_4_5'|'LEVEL_MINUS_6_0'|'LEVEL_MINUS_INF'|null $LtRtSurroundMixLevel
 * @property list<Ac4Presentation>|null $Presentations
 * @property 'AUTO'|'LO_RO'|'LT_RT'|null $StereoDownmix
 */
class Ac4Settings extends Shape
{
    /**
     * @param array{
     *     Bitrate?: double|null,
     *     DialogueEnhancementMaxGain?: double|null,
     *     DynamicRangeCompressionFlatPanelTv?: 'AUTO'|'FILM_LIGHT'|'FILM_STANDARD'|'MUSIC_LIGHT'|'MUSIC_STANDARD'|'NONE'|'SPEECH'|null,
     *     DynamicRangeCompressionHomeTheater?: 'AUTO'|'FILM_LIGHT'|'FILM_STANDARD'|'MUSIC_LIGHT'|'MUSIC_STANDARD'|'NONE'|'SPEECH'|null,
     *     DynamicRangeCompressionPortableHeadphones?: 'AUTO'|'FILM_LIGHT'|'FILM_STANDARD'|'MUSIC_LIGHT'|'MUSIC_STANDARD'|'NONE'|'SPEECH'|null,
     *     DynamicRangeCompressionPortableSpeakers?: 'AUTO'|'FILM_LIGHT'|'FILM_STANDARD'|'MUSIC_LIGHT'|'MUSIC_STANDARD'|'NONE'|'SPEECH'|null,
     *     HeightDownmixGain?: 'AUTO'|'GAIN_0_0'|'GAIN_MINUS_12_0'|'GAIN_MINUS_1_5'|'GAIN_MINUS_3_0'|'GAIN_MINUS_4_5'|'GAIN_MINUS_6_0'|'GAIN_MINUS_9_0'|'GAIN_MINUS_INF'|null,
     *     HeightDownmixTarget?: 'AUTO'|'FRONT'|'FRONT_AND_SURROUND'|'SURROUND'|null,
     *     LoRoCenterMixLevel?: 'AUTO'|'LEVEL_0_0'|'LEVEL_MINUS_1_5'|'LEVEL_MINUS_3_0'|'LEVEL_MINUS_4_5'|'LEVEL_MINUS_6_0'|'LEVEL_PLUS_1_5'|'LEVEL_PLUS_3_0'|null,
     *     LoRoSurroundMixLevel?: 'AUTO'|'LEVEL_0_0'|'LEVEL_MINUS_1_5'|'LEVEL_MINUS_3_0'|'LEVEL_MINUS_4_5'|'LEVEL_MINUS_6_0'|'LEVEL_MINUS_INF'|null,
     *     LtRtCenterMixLevel?: 'AUTO'|'LEVEL_0_0'|'LEVEL_MINUS_1_5'|'LEVEL_MINUS_3_0'|'LEVEL_MINUS_4_5'|'LEVEL_MINUS_6_0'|'LEVEL_PLUS_1_5'|'LEVEL_PLUS_3_0'|null,
     *     LtRtSurroundMixLevel?: 'AUTO'|'LEVEL_0_0'|'LEVEL_MINUS_1_5'|'LEVEL_MINUS_3_0'|'LEVEL_MINUS_4_5'|'LEVEL_MINUS_6_0'|'LEVEL_MINUS_INF'|null,
     *     Presentations?: list<Ac4Presentation>|null,
     *     StereoDownmix?: 'AUTO'|'LO_RO'|'LT_RT'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
