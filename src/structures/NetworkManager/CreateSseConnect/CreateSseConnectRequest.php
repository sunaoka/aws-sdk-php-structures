<?php

namespace Sunaoka\Aws\Structures\NetworkManager\CreateSseConnect;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $Description
 * @property list<string> $SseRegions
 * @property string $SseVendor
 * @property 'BRING_YOUR_OWN_LICENSE'|'AWS_MARKETPLACE'|null $SseLicenseModel
 * @property bool|null $DryRun
 * @property list<Shapes\Tag>|null $Tags
 * @property string|null $ClientToken
 */
class CreateSseConnectRequest extends Request
{
    /**
     * @param array{
     *     Description?: string|null,
     *     SseRegions: list<string>,
     *     SseVendor: string,
     *     SseLicenseModel?: 'BRING_YOUR_OWN_LICENSE'|'AWS_MARKETPLACE'|null,
     *     DryRun?: bool|null,
     *     Tags?: list<Shapes\Tag>|null,
     *     ClientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
