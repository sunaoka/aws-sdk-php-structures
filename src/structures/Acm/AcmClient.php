<?php

namespace Sunaoka\Aws\Structures\Acm;

class AcmClient extends \Aws\Acm\AcmClient
{
    use AddTagsToCertificate\AddTagsToCertificateTrait;
    use CreateAcmeDomainValidation\CreateAcmeDomainValidationTrait;
    use CreateAcmeEndpoint\CreateAcmeEndpointTrait;
    use CreateAcmeExternalAccountBinding\CreateAcmeExternalAccountBindingTrait;
    use DeleteAcmeDomainValidation\DeleteAcmeDomainValidationTrait;
    use DeleteAcmeEndpoint\DeleteAcmeEndpointTrait;
    use DeleteAcmeExternalAccountBinding\DeleteAcmeExternalAccountBindingTrait;
    use DeleteCertificate\DeleteCertificateTrait;
    use DeleteMemberCertificate\DeleteMemberCertificateTrait;
    use DeleteMemberCertificateAuthority\DeleteMemberCertificateAuthorityTrait;
    use DescribeAcmeAccount\DescribeAcmeAccountTrait;
    use DescribeAcmeDomainValidation\DescribeAcmeDomainValidationTrait;
    use DescribeAcmeEndpoint\DescribeAcmeEndpointTrait;
    use DescribeAcmeExternalAccountBinding\DescribeAcmeExternalAccountBindingTrait;
    use DescribeCertificate\DescribeCertificateTrait;
    use ExportCertificate\ExportCertificateTrait;
    use GetAccountConfiguration\GetAccountConfigurationTrait;
    use GetAcmeExternalAccountBindingCredentials\GetAcmeExternalAccountBindingCredentialsTrait;
    use GetCertificate\GetCertificateTrait;
    use GetInventoryConfiguration\GetInventoryConfigurationTrait;
    use GetInventoryInsights\GetInventoryInsightsTrait;
    use ImportCertificate\ImportCertificateTrait;
    use ListAcmeAccounts\ListAcmeAccountsTrait;
    use ListAcmeDomainValidations\ListAcmeDomainValidationsTrait;
    use ListAcmeEndpoints\ListAcmeEndpointsTrait;
    use ListAcmeExternalAccountBindings\ListAcmeExternalAccountBindingsTrait;
    use ListCertificateDomainValidations\ListCertificateDomainValidationsTrait;
    use ListCertificates\ListCertificatesTrait;
    use ListInventoryFindings\ListInventoryFindingsTrait;
    use ListInventoryRelatedResources\ListInventoryRelatedResourcesTrait;
    use ListInventoryUsages\ListInventoryUsagesTrait;
    use ListTagsForCertificate\ListTagsForCertificateTrait;
    use ListTagsForResource\ListTagsForResourceTrait;
    use PutAccountConfiguration\PutAccountConfigurationTrait;
    use PutInventoryConfiguration\PutInventoryConfigurationTrait;
    use RemoveTagsFromCertificate\RemoveTagsFromCertificateTrait;
    use RenewCertificate\RenewCertificateTrait;
    use RenewMemberCertificate\RenewMemberCertificateTrait;
    use RequestCertificate\RequestCertificateTrait;
    use ResendValidationEmail\ResendValidationEmailTrait;
    use RestoreMemberCertificateAuthority\RestoreMemberCertificateAuthorityTrait;
    use RevokeAcmeAccount\RevokeAcmeAccountTrait;
    use RevokeAcmeExternalAccountBinding\RevokeAcmeExternalAccountBindingTrait;
    use RevokeCertificate\RevokeCertificateTrait;
    use RevokeMemberCertificate\RevokeMemberCertificateTrait;
    use RevokeMemberIssuedCertificate\RevokeMemberIssuedCertificateTrait;
    use SearchCertificates\SearchCertificatesTrait;
    use SearchInventory\SearchInventoryTrait;
    use TagResource\TagResourceTrait;
    use UntagResource\UntagResourceTrait;
    use UpdateAcmeDomainValidation\UpdateAcmeDomainValidationTrait;
    use UpdateAcmeEndpoint\UpdateAcmeEndpointTrait;
    use UpdateCertificateOptions\UpdateCertificateOptionsTrait;
    use UpdateMemberCertificateAuthority\UpdateMemberCertificateAuthorityTrait;
    use UpdateMemberCertificateOptions\UpdateMemberCertificateOptionsTrait;
}
