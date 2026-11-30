<?php

namespace Sunaoka\Aws\Structures\Glue\PostLineageEvent;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Event
 */
class PostLineageEventRequest extends Request
{
    /**
     * @param array{Event: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
