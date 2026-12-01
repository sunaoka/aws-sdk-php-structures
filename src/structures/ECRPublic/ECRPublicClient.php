<?php

namespace Sunaoka\Aws\Structures\ECRPublic;

class ECRPublicClient extends \Aws\ECRPublic\ECRPublicClient
{
    use AssociateRepositories\AssociateRepositoriesTrait;
    use BatchCheckLayerAvailability\BatchCheckLayerAvailabilityTrait;
    use BatchDeleteImage\BatchDeleteImageTrait;
    use CompleteLayerUpload\CompleteLayerUploadTrait;
    use CreatePremiumRepository\CreatePremiumRepositoryTrait;
    use CreateRepository\CreateRepositoryTrait;
    use DeletePremiumRepository\DeletePremiumRepositoryTrait;
    use DeletePremiumRepositoryPolicy\DeletePremiumRepositoryPolicyTrait;
    use DeleteRepository\DeleteRepositoryTrait;
    use DeleteRepositoryPolicy\DeleteRepositoryPolicyTrait;
    use DescribeEntitledImageTags\DescribeEntitledImageTagsTrait;
    use DescribeEntitledImages\DescribeEntitledImagesTrait;
    use DescribeEntitledRepositories\DescribeEntitledRepositoriesTrait;
    use DescribeImageScanFindings\DescribeImageScanFindingsTrait;
    use DescribeImageTags\DescribeImageTagsTrait;
    use DescribeImages\DescribeImagesTrait;
    use DescribePremiumRepositories\DescribePremiumRepositoriesTrait;
    use DescribeRegistries\DescribeRegistriesTrait;
    use DescribeRepositories\DescribeRepositoriesTrait;
    use DisassociateRepositories\DisassociateRepositoriesTrait;
    use GetAuthorizationToken\GetAuthorizationTokenTrait;
    use GetDownloadUrlForPublisherReport\GetDownloadUrlForPublisherReportTrait;
    use GetPremiumRepositoryCatalogData\GetPremiumRepositoryCatalogDataTrait;
    use GetPremiumRepositoryPolicy\GetPremiumRepositoryPolicyTrait;
    use GetRegistryCatalogData\GetRegistryCatalogDataTrait;
    use GetRepositoryCatalogData\GetRepositoryCatalogDataTrait;
    use GetRepositoryPolicy\GetRepositoryPolicyTrait;
    use InitiateLayerUpload\InitiateLayerUploadTrait;
    use ListPublisherReports\ListPublisherReportsTrait;
    use ListTagsForResource\ListTagsForResourceTrait;
    use PutImage\PutImageTrait;
    use PutPremiumRepositoryCatalogData\PutPremiumRepositoryCatalogDataTrait;
    use PutPremiumRepositoryProducts\PutPremiumRepositoryProductsTrait;
    use PutRegistryCatalogData\PutRegistryCatalogDataTrait;
    use PutRepositoryCatalogData\PutRepositoryCatalogDataTrait;
    use SetImageStatus\SetImageStatusTrait;
    use SetPremiumRepositoryPolicy\SetPremiumRepositoryPolicyTrait;
    use SetRepositoryPolicy\SetRepositoryPolicyTrait;
    use SetRepositoryState\SetRepositoryStateTrait;
    use TagResource\TagResourceTrait;
    use UntagResource\UntagResourceTrait;
    use UploadLayerPart\UploadLayerPartTrait;
}
