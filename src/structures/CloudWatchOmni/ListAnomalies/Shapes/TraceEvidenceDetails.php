<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\ListAnomalies\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<0, max>|null $errorCount
 * @property list<string>|null $alarmedTools
 * @property int<0, max>|null $alarmedToolsOmitted
 */
class TraceEvidenceDetails extends Shape
{
    /**
     * @param array{
     *     errorCount?: int<0, max>|null,
     *     alarmedTools?: list<string>|null,
     *     alarmedToolsOmitted?: int<0, max>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
