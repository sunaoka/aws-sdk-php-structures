<?php

namespace Sunaoka\Aws\Structures\SesV2\CreateConfigurationSet\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ENABLED'|'DISABLED'|null $Status
 * @property string|null $ReplyToLocalPartPrefix
 * @property string|null $ReplyToDisplayName
 * @property string|null $ReplyRuleSetArn
 */
class MessageThreading extends Shape
{
    /**
     * @param array{
     *     Status?: 'ENABLED'|'DISABLED'|null,
     *     ReplyToLocalPartPrefix?: string|null,
     *     ReplyToDisplayName?: string|null,
     *     ReplyRuleSetArn?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
