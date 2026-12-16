<?php

namespace Sunaoka\Aws\Structures\CODA\CreateDelegation;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 * @property string $PackageArn
 * @property string $DefaultAccessGroupArn
 * @property Shapes\DelegationTarget $Target
 * @property string|null $TargetName
 * @property \Aws\Api\DateTimeResult $ExpiresAt
 * @property string|null $Message
 * @property string|null $Description
 * @property list<Shapes\DelegationCapabilityParameter>|null $CapabilityParameters
 * @property array<string, string>|null $RoleTags
 * @property array<string, string>|null $Tags
 */
class CreateDelegationRequest extends Request
{
    /**
     * @param array{
     *     ClientToken?: string|null,
     *     PackageArn: string,
     *     DefaultAccessGroupArn: string,
     *     Target: Shapes\DelegationTarget,
     *     TargetName?: string|null,
     *     ExpiresAt: \Aws\Api\DateTimeResult,
     *     Message?: string|null,
     *     Description?: string|null,
     *     CapabilityParameters?: list<Shapes\DelegationCapabilityParameter>|null,
     *     RoleTags?: array<string, string>|null,
     *     Tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
