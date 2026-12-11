<?php

namespace Sunaoka\Aws\Structures\PcaConnectorAd\DeleteTemplateGroupAccessControlEntry;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $TemplateArn
 * @property string $GroupSecurityIdentifier
 */
class DeleteTemplateGroupAccessControlEntryRequest extends Request
{
    /**
     * @param array{
     *     TemplateArn: string,
     *     GroupSecurityIdentifier: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
