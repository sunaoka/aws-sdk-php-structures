<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetDomainAssociation;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 * @property string $DomainName
 */
class GetDomainAssociationRequest extends Request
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
