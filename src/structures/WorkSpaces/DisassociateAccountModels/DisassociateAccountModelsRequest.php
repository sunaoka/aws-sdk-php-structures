<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\DisassociateAccountModels;

use Sunaoka\Aws\Structures\Request;

/**
 * @property list<string> $ModelIds
 */
class DisassociateAccountModelsRequest extends Request
{
    /**
     * @param array{ModelIds: list<string>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
