<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCore\InitiatePaymentIntent;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $paymentManagerArn
 * @property string $paymentConnectorId
 * @property string $paymentIntentId
 * @property string $partnerIntentReference
 * @property Shapes\PartnerIntentData $partnerIntentData
 */
class InitiatePaymentIntentResponse extends Response
{
}
