<?php

namespace Sunaoka\Aws\Structures\PcaConnectorAd\CreateTemplateGroupAccessControlEntry;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $TemplateArn
 * @property string $GroupSecurityIdentifier
 * @property string $GroupDisplayName
 * @property Shapes\AccessRights $AccessRights
 * @property string|null $ClientToken
 */
class CreateTemplateGroupAccessControlEntryRequest extends Request
{
    /**
     * @param array{
     *     TemplateArn: string,
     *     GroupSecurityIdentifier: string,
     *     GroupDisplayName: string,
     *     AccessRights: Shapes\AccessRights,
     *     ClientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
