<?php

namespace Sunaoka\Aws\Structures\BackupExternal\CreateAppliance\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $SubnetGateway
 * @property string $SubnetMask
 * @property list<string> $DnsServers
 * @property list<string> $NtpServers
 * @property string|null $DomainName
 * @property list<string>|null $SearchDomains
 */
class ApplianceNetworkConfigurationForCreate extends Shape
{
    /**
     * @param array{
     *     SubnetGateway: string,
     *     SubnetMask: string,
     *     DnsServers: list<string>,
     *     NtpServers: list<string>,
     *     DomainName?: string|null,
     *     SearchDomains?: list<string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
