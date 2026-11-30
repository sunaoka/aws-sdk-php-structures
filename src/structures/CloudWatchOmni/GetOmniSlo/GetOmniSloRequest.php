<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\GetOmniSlo;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $spaceId
 * @property string $sloId
 */
class GetOmniSloRequest extends Request
{
    /**
     * @param array{
     *     spaceId: string,
     *     sloId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
