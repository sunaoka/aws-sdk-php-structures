<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\GetPaymentModelEligibility;

use Sunaoka\Aws\Structures\Response;

/**
 * @property 'POSTPAID'|'PREPAID' $paymentModel
 * @property bool|null $isMemberAccount
 * @property bool|null $isSorSupported
 * @property bool|null $isIndividualSubscriptionAllowed
 */
class GetPaymentModelEligibilityResponse extends Response
{
}
