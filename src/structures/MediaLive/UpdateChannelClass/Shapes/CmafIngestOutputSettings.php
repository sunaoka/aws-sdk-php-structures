<?php

namespace Sunaoka\Aws\Structures\MediaLive\UpdateChannelClass\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $NameModifier
 * @property string|null $SwitchingSetId
 */
class CmafIngestOutputSettings extends Shape
{
    /**
     * @param array{
     *     NameModifier?: string|null,
     *     SwitchingSetId?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
