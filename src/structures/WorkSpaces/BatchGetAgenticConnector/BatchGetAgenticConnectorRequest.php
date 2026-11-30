<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\BatchGetAgenticConnector;

use Sunaoka\Aws\Structures\Request;

/**
 * @property list<string> $AgenticConnectorIds
 */
class BatchGetAgenticConnectorRequest extends Request
{
    /**
     * @param array{AgenticConnectorIds: list<string>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
