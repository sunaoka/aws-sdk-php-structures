<?php

namespace Sunaoka\Aws\Structures\MediaTailor\ListFunctions\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'JSONATA' $Runtime
 * @property array<string, string>|null $Output
 * @property list<'EVENT_SCTE_35_BINARY'|'EVENT_SCTE_35_SPLICE_INFO'> $NodeFilter
 * @property string|null $RunCondition
 */
class DashNodeProcessorConfiguration extends Shape
{
    /**
     * @param array{
     *     Runtime: 'JSONATA',
     *     Output?: array<string, string>|null,
     *     NodeFilter: list<'EVENT_SCTE_35_BINARY'|'EVENT_SCTE_35_SPLICE_INFO'>,
     *     RunCondition?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
