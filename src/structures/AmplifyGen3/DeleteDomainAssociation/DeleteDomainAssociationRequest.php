<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\DeleteDomainAssociation;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 * @property string $DomainName
 */
class DeleteDomainAssociationRequest extends Request
{
    /**
     * @param array{
     *     AppName: string,
     *     DomainName: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
