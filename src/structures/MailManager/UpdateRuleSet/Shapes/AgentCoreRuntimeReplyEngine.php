<?php

namespace Sunaoka\Aws\Structures\MailManager\UpdateRuleSet\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $AgentRuntimeArn
 * @property string|null $RuntimeQualifier
 */
class AgentCoreRuntimeReplyEngine extends Shape
{
    /**
     * @param array{
     *     AgentRuntimeArn: string,
     *     RuntimeQualifier?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
