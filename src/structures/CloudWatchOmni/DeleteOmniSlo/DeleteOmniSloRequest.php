<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\DeleteOmniSlo;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $spaceId
 * @property string $sloId
 * @property bool|null $force
 */
class DeleteOmniSloRequest extends Request
{
    /**
     * @param array{
     *     spaceId: string,
     *     sloId: string,
     *     force?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
