<?php

namespace Sunaoka\Aws\Structures\MailManager\GetArchiveMessage\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $ArchivedMessageId
 * @property string|null $ParentArchivedMessageId
 * @property \Aws\Api\DateTimeResult $ReceivedTimestamp
 * @property 'ROOT'|'LINKED'|'UNLINKED'|'CONFLICT' $LinkState
 */
class ArchiveThreadMessage extends Shape
{
    /**
     * @param array{
     *     ArchivedMessageId: string,
     *     ParentArchivedMessageId?: string|null,
     *     ReceivedTimestamp: \Aws\Api\DateTimeResult,
     *     LinkState: 'ROOT'|'LINKED'|'UNLINKED'|'CONFLICT'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
