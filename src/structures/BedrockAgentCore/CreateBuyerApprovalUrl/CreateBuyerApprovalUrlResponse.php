<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCore\CreateBuyerApprovalUrl;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $paymentIntentId
 * @property int<1, max> $paymentIntentVersion
 * @property string $buyerApprovalUrl
 * @property \Aws\Api\DateTimeResult $expiresAt
 */
class CreateBuyerApprovalUrlResponse extends Response
{
}
