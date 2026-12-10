<?php

namespace Sunaoka\Aws\Structures\MailManager\UpdateRuleSet\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $FunctionArn
 */
class LambdaReplyEngine extends Shape
{
    /**
     * @param array{FunctionArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
