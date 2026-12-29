<?php

namespace Sunaoka\Aws\Structures\MediaLive\RestartChannelPipelines\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'COMPLETE_MAIN'|'EMERGENCY'|null $BitstreamMode
 * @property 'CODING_MODE_2_0'|'CODING_MODE_5_1'|'CODING_MODE_5_1_4'|null $CodingMode
 */
class Ac4Bed extends Shape
{
    /**
     * @param array{
     *     BitstreamMode?: 'COMPLETE_MAIN'|'EMERGENCY'|null,
     *     CodingMode?: 'CODING_MODE_2_0'|'CODING_MODE_5_1'|'CODING_MODE_5_1_4'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
