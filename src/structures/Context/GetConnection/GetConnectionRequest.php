<?php

namespace Sunaoka\Aws\Structures\Context\GetConnection;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $connectionId
 */
class GetConnectionRequest extends Request
{
    /**
     * @param array{connectionId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
