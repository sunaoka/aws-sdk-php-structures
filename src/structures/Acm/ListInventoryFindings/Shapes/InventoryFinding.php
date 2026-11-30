<?php

namespace Sunaoka\Aws\Structures\Acm\ListInventoryFindings\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $FindingId
 * @property string $CertificateIdentifier
 * @property 'NO_VALID_CERTIFICATE'|'ACM_RENEWAL_OVERDUE'|'EXPIRING_SOON'|'NO_USAGE_EVIDENCE'|'EXPIRED_CERTIFICATE_IN_USE' $RuleId
 * @property 'CRITICAL'|'HIGH'|'MEDIUM'|'LOW'|'INFORMATIONAL' $Severity
 * @property FindingScope $Scope
 * @property 'USAGE_NOT_OBSERVABLE'|'EXPIRED_NOT_IN_USE'|'NOT_IN_USE'|null $Reason
 * @property string|null $Expected
 * @property string|null $Actual
 * @property string|null $Remediation
 * @property \Aws\Api\DateTimeResult $EvaluatedAt
 */
class InventoryFinding extends Shape
{
    /**
     * @param array{
     *     FindingId: string,
     *     CertificateIdentifier: string,
     *     RuleId: 'NO_VALID_CERTIFICATE'|'ACM_RENEWAL_OVERDUE'|'EXPIRING_SOON'|'NO_USAGE_EVIDENCE'|'EXPIRED_CERTIFICATE_IN_USE',
     *     Severity: 'CRITICAL'|'HIGH'|'MEDIUM'|'LOW'|'INFORMATIONAL',
     *     Scope: FindingScope,
     *     Reason?: 'USAGE_NOT_OBSERVABLE'|'EXPIRED_NOT_IN_USE'|'NOT_IN_USE'|null,
     *     Expected?: string|null,
     *     Actual?: string|null,
     *     Remediation?: string|null,
     *     EvaluatedAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
