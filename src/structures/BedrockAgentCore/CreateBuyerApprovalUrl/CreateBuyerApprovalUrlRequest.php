<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCore\CreateBuyerApprovalUrl;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $userId
 * @property string|null $agentName
 * @property string $paymentManagerArn
 * @property string $paymentIntentId
 * @property string $parentOrigin
 * @property string|null $clientToken
 */
class CreateBuyerApprovalUrlRequest extends Request
{
    /**
     * @param array{
     *     userId?: string|null,
     *     agentName?: string|null,
     *     paymentManagerArn: string,
     *     paymentIntentId: string,
     *     parentOrigin: string,
     *     clientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
