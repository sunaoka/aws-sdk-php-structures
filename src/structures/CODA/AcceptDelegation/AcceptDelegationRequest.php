<?php

namespace Sunaoka\Aws\Structures\CODA\AcceptDelegation;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 * @property string $DelegationArn
 * @property list<'POLICY_AND_SCOPE_REVIEWED'> $Acknowledgments
 * @property list<Shapes\DelegationCapabilityParameter>|null $CapabilityParameters
 */
class AcceptDelegationRequest extends Request
{
    /**
     * @param array{
     *     ClientToken?: string|null,
     *     DelegationArn: string,
     *     Acknowledgments: list<'POLICY_AND_SCOPE_REVIEWED'>,
     *     CapabilityParameters?: list<Shapes\DelegationCapabilityParameter>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
