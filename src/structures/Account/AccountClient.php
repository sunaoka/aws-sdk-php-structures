<?php

namespace Sunaoka\Aws\Structures\Account;

class AccountClient extends \Aws\Account\AccountClient
{
    use AcceptPrimaryEmailUpdate\AcceptPrimaryEmailUpdateTrait;
    use DeleteAlternateContact\DeleteAlternateContactTrait;
    use DeleteMpaConfiguration\DeleteMpaConfigurationTrait;
    use DisableRegion\DisableRegionTrait;
    use EnableRegion\EnableRegionTrait;
    use GetAccountInformation\GetAccountInformationTrait;
    use GetAlternateContact\GetAlternateContactTrait;
    use GetContactInformation\GetContactInformationTrait;
    use GetGovCloudAccountInformation\GetGovCloudAccountInformationTrait;
    use GetMpaConfiguration\GetMpaConfigurationTrait;
    use GetPrimaryEmail\GetPrimaryEmailTrait;
    use GetPrimaryEmailUpdateStatus\GetPrimaryEmailUpdateStatusTrait;
    use GetRegionOptStatus\GetRegionOptStatusTrait;
    use ListRegions\ListRegionsTrait;
    use PutAccountName\PutAccountNameTrait;
    use PutAlternateContact\PutAlternateContactTrait;
    use PutContactInformation\PutContactInformationTrait;
    use PutMpaConfiguration\PutMpaConfigurationTrait;
    use SendPhoneNumberVerification\SendPhoneNumberVerificationTrait;
    use StartPrimaryEmailUpdate\StartPrimaryEmailUpdateTrait;
    use VerifyPhoneNumber\VerifyPhoneNumberTrait;
}
