<?php

namespace Sunaoka\Aws\Structures\MediaLive\RestartChannelPipelines\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Name
 * @property list<string> $VideoDescriptionNames
 */
class MotionGraphicsOverlay extends Shape
{
    /**
     * @param array{
     *     Name: string,
     *     VideoDescriptionNames: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
