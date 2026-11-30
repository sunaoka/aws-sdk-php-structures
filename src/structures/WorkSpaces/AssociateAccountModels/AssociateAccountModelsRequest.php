<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\AssociateAccountModels;

use Sunaoka\Aws\Structures\Request;

/**
 * @property list<string> $ModelIds
 */
class AssociateAccountModelsRequest extends Request
{
    /**
     * @param array{ModelIds: list<string>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
