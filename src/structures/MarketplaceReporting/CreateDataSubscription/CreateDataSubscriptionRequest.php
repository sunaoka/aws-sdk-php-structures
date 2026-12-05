<?php

namespace Sunaoka\Aws\Structures\MarketplaceReporting\CreateDataSubscription;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $datasetIdentifier
 * @property 'S3' $deliveryMethod
 * @property string $s3Arn
 * @property string $kmsKeyArn
 * @property string|null $clientToken
 * @property array<string, string>|null $tags
 */
class CreateDataSubscriptionRequest extends Request
{
    /**
     * @param array{
     *     datasetIdentifier: string,
     *     deliveryMethod: 'S3',
     *     s3Arn: string,
     *     kmsKeyArn: string,
     *     clientToken?: string|null,
     *     tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
