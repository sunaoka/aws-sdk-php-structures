<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\BatchGetAgenticContextMetadata;

use Sunaoka\Aws\Structures\Request;

/**
 * @property list<string> $AgenticContextIds
 */
class BatchGetAgenticContextMetadataRequest extends Request
{
    /**
     * @param array{AgenticContextIds: list<string>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
