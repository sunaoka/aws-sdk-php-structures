<?php

namespace Sunaoka\Aws\Structures\MediaLive\RestartChannelPipelines\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property double $EmbeddingFrequency
 * @property 'FRAMES'|'MILLISECONDS'|'NONE'|'PERIODICAL'|null $FrequencyMode
 * @property int|null $InitialOffset
 * @property 'CUSTOM'|'LIGHT'|'MEDIUM'|'STRONG' $Preset
 * @property double|null $PsnrHf
 * @property double|null $PsnrLf
 * @property double $SceneCut
 * @property double|null $Strength
 */
class AbWatermarkingVmaskProfile extends Shape
{
    /**
     * @param array{
     *     EmbeddingFrequency: double,
     *     FrequencyMode?: 'FRAMES'|'MILLISECONDS'|'NONE'|'PERIODICAL'|null,
     *     InitialOffset?: int|null,
     *     Preset: 'CUSTOM'|'LIGHT'|'MEDIUM'|'STRONG',
     *     PsnrHf?: double|null,
     *     PsnrLf?: double|null,
     *     SceneCut: double,
     *     Strength?: double|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
