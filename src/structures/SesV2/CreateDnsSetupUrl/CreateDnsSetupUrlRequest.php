<?php

namespace Sunaoka\Aws\Structures\SesV2\CreateDnsSetupUrl;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $EmailIdentity
 * @property Shapes\DnsSetupDkim|null $Dkim
 * @property Shapes\DnsSetupMailFrom|null $MailFrom
 * @property Shapes\DnsSetupDmarc|null $Dmarc
 * @property Shapes\DnsSetupTracking|null $Tracking
 * @property Shapes\DnsSetupBimi|null $Bimi
 */
class CreateDnsSetupUrlRequest extends Request
{
    /**
     * @param array{
     *     EmailIdentity: string,
     *     Dkim?: Shapes\DnsSetupDkim|null,
     *     MailFrom?: Shapes\DnsSetupMailFrom|null,
     *     Dmarc?: Shapes\DnsSetupDmarc|null,
     *     Tracking?: Shapes\DnsSetupTracking|null,
     *     Bimi?: Shapes\DnsSetupBimi|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
