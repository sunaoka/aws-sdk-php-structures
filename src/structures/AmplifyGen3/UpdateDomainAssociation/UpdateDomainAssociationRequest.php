<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateDomainAssociation;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 * @property string $DomainName
 * @property Shapes\Routing|null $Routing
 */
class UpdateDomainAssociationRequest extends Request
{
    /**
     * @param array{
     *     AppName: string,
     *     DomainName: string,
     *     Routing?: Shapes\Routing|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
