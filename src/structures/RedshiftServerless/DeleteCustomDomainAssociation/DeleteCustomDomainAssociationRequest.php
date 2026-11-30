<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\DeleteCustomDomainAssociation;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $workgroupName
 * @property string $customDomainName
 */
class DeleteCustomDomainAssociationRequest extends Request
{
    /**
     * @param array{
     *     workgroupName: string,
     *     customDomainName: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
