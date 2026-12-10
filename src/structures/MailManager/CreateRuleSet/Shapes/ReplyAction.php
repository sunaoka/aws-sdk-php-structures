<?php

namespace Sunaoka\Aws\Structures\MailManager\CreateRuleSet\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'CONTINUE'|'DROP'|null $ActionFailurePolicy
 * @property string $RoleArn
 * @property ReplyEngine $Engine
 * @property string $FromEmailAddress
 * @property int<0, 2160>|null $RetryTimeMinutes
 * @property string|null $ConfigurationSetName
 */
class ReplyAction extends Shape
{
    /**
     * @param array{
     *     ActionFailurePolicy?: 'CONTINUE'|'DROP'|null,
     *     RoleArn: string,
     *     Engine: ReplyEngine,
     *     FromEmailAddress: string,
     *     RetryTimeMinutes?: int<0, 2160>|null,
     *     ConfigurationSetName?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
