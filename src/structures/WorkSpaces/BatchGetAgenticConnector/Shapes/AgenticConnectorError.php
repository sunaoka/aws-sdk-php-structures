<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\BatchGetAgenticConnector\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $AgenticConnectorId
 * @property 'NOT_FOUND' $ErrorCode
 * @property string $Message
 */
class AgenticConnectorError extends Shape
{
    /**
     * @param array{
     *     AgenticConnectorId: string,
     *     ErrorCode: 'NOT_FOUND',
     *     Message: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
