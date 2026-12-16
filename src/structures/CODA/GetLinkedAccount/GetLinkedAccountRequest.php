<?php

namespace Sunaoka\Aws\Structures\CODA\GetLinkedAccount;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $LinkedAccountArn
 */
class GetLinkedAccountRequest extends Request
{
    /**
     * @param array{LinkedAccountArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
