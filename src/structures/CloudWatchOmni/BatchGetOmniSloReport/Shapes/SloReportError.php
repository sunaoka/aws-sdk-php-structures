<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\BatchGetOmniSloReport\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $sloId
 * @property 'NOT_FOUND' $errorCode
 * @property string $message
 */
class SloReportError extends Shape
{
    /**
     * @param array{
     *     sloId: string,
     *     errorCode: 'NOT_FOUND',
     *     message: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
