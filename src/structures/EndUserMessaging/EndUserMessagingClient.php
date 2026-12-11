<?php

namespace Sunaoka\Aws\Structures\EndUserMessaging;

class EndUserMessagingClient extends \Aws\EndUserMessaging\EndUserMessagingClient
{
    use CreateAgreementAcceptance\CreateAgreementAcceptanceTrait;
    use CreateBrandProfile\CreateBrandProfileTrait;
    use CreateBrandProfileAttributes\CreateBrandProfileAttributesTrait;
    use CreateBrandProfileFromRegistration\CreateBrandProfileFromRegistrationTrait;
    use CreateNotifyCodeConfiguration\CreateNotifyCodeConfigurationTrait;
    use CreateRegistrationsFromBrandProfile\CreateRegistrationsFromBrandProfileTrait;
    use DeleteAgreementAcceptance\DeleteAgreementAcceptanceTrait;
    use DeleteBrandProfile\DeleteBrandProfileTrait;
    use DeleteBrandProfileAttribute\DeleteBrandProfileAttributeTrait;
    use DeleteNotifyCodeConfiguration\DeleteNotifyCodeConfigurationTrait;
    use GetAgreement\GetAgreementTrait;
    use GetAgreementAcceptance\GetAgreementAcceptanceTrait;
    use GetBrandProfile\GetBrandProfileTrait;
    use GetBrandProfileAttribute\GetBrandProfileAttributeTrait;
    use GetJob\GetJobTrait;
    use GetNotifyCodeConfiguration\GetNotifyCodeConfigurationTrait;
    use ListAgreementAcceptances\ListAgreementAcceptancesTrait;
    use ListAgreements\ListAgreementsTrait;
    use ListBrandProfileAttributes\ListBrandProfileAttributesTrait;
    use ListBrandProfiles\ListBrandProfilesTrait;
    use ListJobs\ListJobsTrait;
    use ListNotifyCodeConfigurations\ListNotifyCodeConfigurationsTrait;
    use ListRegistrationsFromBrandProfile\ListRegistrationsFromBrandProfileTrait;
    use ListTagsForResource\ListTagsForResourceTrait;
    use SendNotifyCodeVerification\SendNotifyCodeVerificationTrait;
    use TagResource\TagResourceTrait;
    use UntagResource\UntagResourceTrait;
    use UpdateAgreementAcceptance\UpdateAgreementAcceptanceTrait;
    use UpdateBrandProfile\UpdateBrandProfileTrait;
    use UpdateBrandProfileAttribute\UpdateBrandProfileAttributeTrait;
    use UpdateBrandProfileFromRegistration\UpdateBrandProfileFromRegistrationTrait;
    use UpdateNotifyCodeConfiguration\UpdateNotifyCodeConfigurationTrait;
    use UpdateRegistrationsFromBrandProfile\UpdateRegistrationsFromBrandProfileTrait;
    use ValidateNotifyCodeVerification\ValidateNotifyCodeVerificationTrait;
}
