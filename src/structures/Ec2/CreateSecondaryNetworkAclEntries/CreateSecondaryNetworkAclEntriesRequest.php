<?php

namespace Sunaoka\Aws\Structures\Ec2\CreateSecondaryNetworkAclEntries;

use Sunaoka\Aws\Structures\Request;

/**
 * @property bool|null $DryRun
 * @property list<Shapes\SecondaryNetworkAclEntryRequest> $Entries
 * @property string $SecondaryNetworkAclId
 */
class CreateSecondaryNetworkAclEntriesRequest extends Request
{
    /**
     * @param array{
     *     DryRun?: bool|null,
     *     Entries: list<Shapes\SecondaryNetworkAclEntryRequest>,
     *     SecondaryNetworkAclId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
