<?php

namespace Sunaoka\Aws\Structures\NetworkManager\CreateSseConnectTransitGatewayAttachment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $SseConnectId
 * @property string $TransitGatewayArn
 * @property bool|null $DryRun
 * @property list<Shapes\Tag>|null $Tags
 * @property string|null $ClientToken
 */
class CreateSseConnectTransitGatewayAttachmentRequest extends Request
{
    /**
     * @param array{
     *     SseConnectId: string,
     *     TransitGatewayArn: string,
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
