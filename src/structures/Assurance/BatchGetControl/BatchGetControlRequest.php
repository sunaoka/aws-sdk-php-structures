<?php

namespace Sunaoka\Aws\Structures\Assurance\BatchGetControl;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property list<Shapes\ControlKey> $keys
 */
class BatchGetControlRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     keys: list<Shapes\ControlKey>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
