<?php

namespace Sunaoka\Aws\Structures\MailManager\UpdateRuleSet\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $AgentHarnessArn
 * @property string|null $HarnessQualifier
 */
class AgentCoreHarnessReplyEngine extends Shape
{
    /**
     * @param array{
     *     AgentHarnessArn: string,
     *     HarnessQualifier?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
