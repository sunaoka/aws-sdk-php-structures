<?php

namespace Sunaoka\Aws\Structures\SesV2\CreateDnsSetupUrl\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'INCLUDED'|'SKIPPED' $Outcome
 * @property 'EXISTING_RECORD'|'CONFLICT'|'NOT_CONFIGURED'|'EXTERNAL_KEY'|null $Reason
 */
class DnsSetupRecordsResult extends Shape
{
    /**
     * @param array{
     *     Outcome: 'INCLUDED'|'SKIPPED',
     *     Reason?: 'EXISTING_RECORD'|'CONFLICT'|'NOT_CONFIGURED'|'EXTERNAL_KEY'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
