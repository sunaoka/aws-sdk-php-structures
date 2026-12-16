<?php

namespace Sunaoka\Aws\Structures\CODA;

class CODAClient extends \Aws\CODA\CODAClient
{
    use AcceptDelegation\AcceptDelegationTrait;
    use AcceptDelegationRenewal\AcceptDelegationRenewalTrait;
    use AssociateCapabilityGrant\AssociateCapabilityGrantTrait;
    use CancelDelegation\CancelDelegationTrait;
    use CreateAccessGroup\CreateAccessGroupTrait;
    use CreateCapability\CreateCapabilityTrait;
    use CreateDelegation\CreateDelegationTrait;
    use CreateDelegationRenewal\CreateDelegationRenewalTrait;
    use CreatePackage\CreatePackageTrait;
    use DeleteAccessGroup\DeleteAccessGroupTrait;
    use DeleteCapability\DeleteCapabilityTrait;
    use DeletePackage\DeletePackageTrait;
    use DisassociateCapabilityGrant\DisassociateCapabilityGrantTrait;
    use GetAccessGroup\GetAccessGroupTrait;
    use GetAccessGroupPolicy\GetAccessGroupPolicyTrait;
    use GetCapability\GetCapabilityTrait;
    use GetCapabilityGrant\GetCapabilityGrantTrait;
    use GetDelegation\GetDelegationTrait;
    use GetLinkedAccount\GetLinkedAccountTrait;
    use GetPackage\GetPackageTrait;
    use GetSettings\GetSettingsTrait;
    use ListAccessGroups\ListAccessGroupsTrait;
    use ListCapabilities\ListCapabilitiesTrait;
    use ListCapabilityGrants\ListCapabilityGrantsTrait;
    use ListDelegations\ListDelegationsTrait;
    use ListLinkedAccounts\ListLinkedAccountsTrait;
    use ListPackages\ListPackagesTrait;
    use ListTagsForResource\ListTagsForResourceTrait;
    use PutAccessGroupPolicy\PutAccessGroupPolicyTrait;
    use RejectDelegation\RejectDelegationTrait;
    use RejectDelegationRenewal\RejectDelegationRenewalTrait;
    use RevokeDelegation\RevokeDelegationTrait;
    use TagResource\TagResourceTrait;
    use UntagResource\UntagResourceTrait;
    use UpdateAccessGroup\UpdateAccessGroupTrait;
    use UpdateLinkedAccount\UpdateLinkedAccountTrait;
    use UpdateSettings\UpdateSettingsTrait;
}
