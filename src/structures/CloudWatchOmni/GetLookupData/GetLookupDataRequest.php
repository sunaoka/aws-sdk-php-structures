<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\GetLookupData;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $identifier
 */
class GetLookupDataRequest extends Request
{
    /**
     * @param array{identifier: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
