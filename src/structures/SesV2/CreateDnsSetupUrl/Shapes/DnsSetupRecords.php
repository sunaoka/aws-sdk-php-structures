<?php

namespace Sunaoka\Aws\Structures\SesV2\CreateDnsSetupUrl\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property DnsSetupRecordsResult|null $Dkim
 * @property DnsSetupRecordsResult|null $MailFrom
 * @property DnsSetupRecordsResult|null $Dmarc
 * @property DnsSetupRecordsResult|null $Tracking
 * @property DnsSetupRecordsResult|null $Bimi
 */
class DnsSetupRecords extends Shape
{
    /**
     * @param array{
     *     Dkim?: DnsSetupRecordsResult|null,
     *     MailFrom?: DnsSetupRecordsResult|null,
     *     Dmarc?: DnsSetupRecordsResult|null,
     *     Tracking?: DnsSetupRecordsResult|null,
     *     Bimi?: DnsSetupRecordsResult|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
