<?php

namespace Sunaoka\Aws\Structures\PcaConnectorAd\GetTemplateGroupAccessControlEntry;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $TemplateArn
 * @property string $GroupSecurityIdentifier
 */
class GetTemplateGroupAccessControlEntryRequest extends Request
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
