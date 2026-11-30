<?php

namespace Sunaoka\Aws\Structures\NetworkManager\CreateSseConnectAttachment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $CoreNetworkId
 * @property string $SseConnectArn
 * @property list<Shapes\Tag>|null $Tags
 * @property string|null $ClientToken
 */
class CreateSseConnectAttachmentRequest extends Request
{
    /**
     * @param array{
     *     CoreNetworkId: string,
     *     SseConnectArn: string,
     *     Tags?: list<Shapes\Tag>|null,
     *     ClientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
