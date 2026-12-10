<?php

namespace Sunaoka\Aws\Structures\MailManager\StartArchiveSearch\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'TO'|'FROM'|'CC'|'SUBJECT'|'MESSAGE_ID'|'IN_REPLY_TO'|'REFERENCES'|'REPLY_TO'|'ENVELOPE_TO'|'ENVELOPE_FROM'|null $Attribute
 */
class ArchiveStringToEvaluate extends Shape
{
    /**
     * @param array{Attribute?: 'TO'|'FROM'|'CC'|'SUBJECT'|'MESSAGE_ID'|'IN_REPLY_TO'|'REFERENCES'|'REPLY_TO'|'ENVELOPE_TO'|'ENVELOPE_FROM'|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
