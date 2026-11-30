<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\StartAgenticAccountSetup\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'NOT_SET_UP'|'SETTING_UP'|'READY'|'SETUP_FAILED'|'FAILED'|'UPDATING'|'UPDATE_FAILED' $Status
 * @property 'INFERENCE_PROVIDER_ACCESS_DENIED'|'GATEWAY_FAILED'|'ROLE_NOT_ASSUMABLE'|'INSUFFICIENT_CAPACITY'|'UNKNOWN'|'INTERNAL_ERROR'|null $ErrorCode
 * @property string|null $ErrorMessage
 */
class AgenticAccountSetup extends Shape
{
    /**
     * @param array{
     *     Status: 'NOT_SET_UP'|'SETTING_UP'|'READY'|'SETUP_FAILED'|'FAILED'|'UPDATING'|'UPDATE_FAILED',
     *     ErrorCode?: 'INFERENCE_PROVIDER_ACCESS_DENIED'|'GATEWAY_FAILED'|'ROLE_NOT_ASSUMABLE'|'INSUFFICIENT_CAPACITY'|'UNKNOWN'|'INTERNAL_ERROR'|null,
     *     ErrorMessage?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
