<?php

namespace Sunaoka\Aws\Structures\PcaConnectorAd\UpdateTemplateGroupAccessControlEntry;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $TemplateArn
 * @property string $GroupSecurityIdentifier
 * @property string|null $GroupDisplayName
 * @property Shapes\AccessRights|null $AccessRights
 */
class UpdateTemplateGroupAccessControlEntryRequest extends Request
{
    /**
     * @param array{
     *     TemplateArn: string,
     *     GroupSecurityIdentifier: string,
     *     GroupDisplayName?: string|null,
     *     AccessRights?: Shapes\AccessRights|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
