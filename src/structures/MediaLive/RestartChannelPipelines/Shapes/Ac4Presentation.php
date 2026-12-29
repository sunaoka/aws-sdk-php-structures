<?php

namespace Sunaoka\Aws\Structures\MediaLive\RestartChannelPipelines\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property Ac4Bed|null $Bed
 * @property string|null $Name
 */
class Ac4Presentation extends Shape
{
    /**
     * @param array{
     *     Bed?: Ac4Bed|null,
     *     Name?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
