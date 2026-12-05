<?php

namespace Sunaoka\Aws\Structures\MediaLive\RestartChannelPipelines\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property double $EmbeddingFrequency
 * @property double $SceneCut
 * @property double $TargetPsnr
 * @property 'FRAMES'|'MILLISECONDS'|'NONE'|'PERIODICAL'|null $FrequencyMode
 * @property int|null $InitialOffset
 */
class AbWatermarkingCustomProfile extends Shape
{
    /**
     * @param array{
     *     EmbeddingFrequency: double,
     *     SceneCut: double,
     *     TargetPsnr: double,
     *     FrequencyMode?: 'FRAMES'|'MILLISECONDS'|'NONE'|'PERIODICAL'|null,
     *     InitialOffset?: int|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
