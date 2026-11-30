<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\DeleteLookup;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $identifier
 */
class DeleteLookupRequest extends Request
{
    /**
     * @param array{identifier: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
