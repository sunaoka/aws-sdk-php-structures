<?php

namespace Sunaoka\Aws\Structures\Context\AcceptCurationProposal\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'REQUEST_EXPIRED'|'CONNECTION_REMOVED' $code
 * @property string $message
 */
class StatusReason extends Shape
{
    /**
     * @param array{
     *     code: 'REQUEST_EXPIRED'|'CONNECTION_REMOVED',
     *     message: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
