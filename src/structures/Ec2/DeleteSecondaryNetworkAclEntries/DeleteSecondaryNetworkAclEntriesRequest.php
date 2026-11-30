<?php

namespace Sunaoka\Aws\Structures\Ec2\DeleteSecondaryNetworkAclEntries;

use Sunaoka\Aws\Structures\Request;

/**
 * @property bool|null $DryRun
 * @property list<Shapes\SecondaryNetworkAclEntryKeyRequest>|null $Entries
 * @property string $SecondaryNetworkAclId
 */
class DeleteSecondaryNetworkAclEntriesRequest extends Request
{
    /**
     * @param array{
     *     DryRun?: bool|null,
     *     Entries?: list<Shapes\SecondaryNetworkAclEntryKeyRequest>|null,
     *     SecondaryNetworkAclId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
