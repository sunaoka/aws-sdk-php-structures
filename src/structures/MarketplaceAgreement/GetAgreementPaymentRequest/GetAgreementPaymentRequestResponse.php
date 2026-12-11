<?php

namespace Sunaoka\Aws\Structures\MarketplaceAgreement\GetAgreementPaymentRequest;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $paymentRequestId
 * @property string|null $agreementId
 * @property 'VALIDATING'|'VALIDATION_FAILED'|'PENDING_APPROVAL'|'APPROVED'|'REJECTED'|'CANCELLED'|null $status
 * @property string|null $statusMessage
 * @property string|null $name
 * @property string|null $description
 * @property string|null $invoiceDescription
 * @property string|null $chargeId
 * @property string|null $chargeAmount
 * @property string|null $currencyCode
 * @property string|null $invoiceId
 * @property \Aws\Api\DateTimeResult|null $createdAt
 * @property \Aws\Api\DateTimeResult|null $updatedAt
 */
class GetAgreementPaymentRequestResponse extends Response
{
}
