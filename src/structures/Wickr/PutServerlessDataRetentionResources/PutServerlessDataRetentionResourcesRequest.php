<?php

namespace Sunaoka\Aws\Structures\Wickr\PutServerlessDataRetentionResources;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $networkId
 * @property string $s3BucketName
 * @property string $kmsKeyArn
 * @property string|null $passwordRecoveryKmsKeyArn
 */
class PutServerlessDataRetentionResourcesRequest extends Request
{
    /**
     * @param array{
     *     networkId: string,
     *     s3BucketName: string,
     *     kmsKeyArn: string,
     *     passwordRecoveryKmsKeyArn?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
