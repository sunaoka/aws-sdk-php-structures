<?php

namespace Sunaoka\Aws\Structures\BackupExternal\UpdateAppliance\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $DomainName
 * @property list<string>|null $SearchDomains
 * @property list<string>|null $DnsServers
 * @property list<string>|null $NtpServers
 */
class ApplianceNetworkConfigurationForUpdate extends Shape
{
    /**
     * @param array{
     *     DomainName?: string|null,
     *     SearchDomains?: list<string>|null,
     *     DnsServers?: list<string>|null,
     *     NtpServers?: list<string>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
