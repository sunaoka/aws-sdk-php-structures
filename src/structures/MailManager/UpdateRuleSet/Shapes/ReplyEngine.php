<?php

namespace Sunaoka\Aws\Structures\MailManager\UpdateRuleSet\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property LambdaReplyEngine|null $Lambda
 * @property AgentCoreRuntimeReplyEngine|null $AgentCoreRuntime
 * @property AgentCoreHarnessReplyEngine|null $AgentCoreHarness
 */
class ReplyEngine extends Shape
{
    /**
     * @param array{
     *     Lambda?: LambdaReplyEngine|null,
     *     AgentCoreRuntime?: AgentCoreRuntimeReplyEngine|null,
     *     AgentCoreHarness?: AgentCoreHarnessReplyEngine|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
