<?php

namespace Sunaoka\Aws\Structures\Ec2\GetIpamPolicyAllocationRules;

use Sunaoka\Aws\Structures\Request;

/**
 * @property bool|null $DryRun
 * @property string $IpamPolicyId
 * @property list<Shapes\Filter>|null $Filters
 * @property string|null $Locale
 * @property 'alb'|'eip'|'rds'|'rnat'|'lambda-network-connector'|'igw-firewall'|'nlb'|null $ResourceType
 * @property int<1, 1000>|null $MaxResults
 * @property string|null $NextToken
 */
class GetIpamPolicyAllocationRulesRequest extends Request
{
    /**
     * @param array{
     *     DryRun?: bool|null,
     *     IpamPolicyId: string,
     *     Filters?: list<Shapes\Filter>|null,
     *     Locale?: string|null,
     *     ResourceType?: 'alb'|'eip'|'rds'|'rnat'|'lambda-network-connector'|'igw-firewall'|'nlb'|null,
     *     MaxResults?: int<1, 1000>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
