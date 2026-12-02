<?php

namespace Sunaoka\Aws\Structures\EKS\DescribePodIdentityAssociation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property bool|null $enabled
 * @property string|null $templateArn
 * @property string|null $providerArn
 */
class WorkloadIdentityConfigResponse extends Shape
{
    /**
     * @param array{
     *     enabled?: bool|null,
     *     templateArn?: string|null,
     *     providerArn?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
