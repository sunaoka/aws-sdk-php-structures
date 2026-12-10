<?php

namespace Sunaoka\Aws\Structures\MailManager\GetArchiveMessage\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'COMPLETE'|'TRUNCATED' $Status
 * @property list<ArchiveThreadMessage> $Messages
 */
class ArchiveMessageThread extends Shape
{
    /**
     * @param array{
     *     Status: 'COMPLETE'|'TRUNCATED',
     *     Messages: list<ArchiveThreadMessage>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
