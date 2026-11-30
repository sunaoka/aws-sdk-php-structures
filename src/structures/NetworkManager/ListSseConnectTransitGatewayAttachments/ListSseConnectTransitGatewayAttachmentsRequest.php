<?php

namespace Sunaoka\Aws\Structures\NetworkManager\ListSseConnectTransitGatewayAttachments;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $SseConnectId
 * @property int<1, 500>|null $MaxResults
 * @property string|null $NextToken
 */
class ListSseConnectTransitGatewayAttachmentsRequest extends Request
{
    /**
     * @param array{
     *     SseConnectId?: string|null,
     *     MaxResults?: int<1, 500>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
