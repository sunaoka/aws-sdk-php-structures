<?php

namespace Sunaoka\Aws\Structures\Glue\GetLineageNode;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Identifier
 */
class GetLineageNodeRequest extends Request
{
    /**
     * @param array{Identifier: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
