<?php

namespace Sunaoka\Aws\Structures\Glue\GetSystemTable;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $SystemTableType
 */
class GetSystemTableRequest extends Request
{
    /**
     * @param array{SystemTableType: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
