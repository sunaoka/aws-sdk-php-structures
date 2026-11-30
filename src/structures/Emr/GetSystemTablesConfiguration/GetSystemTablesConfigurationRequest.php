<?php

namespace Sunaoka\Aws\Structures\Emr\GetSystemTablesConfiguration;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'EMR_EC2'|'EMR_SERVERLESS'|'EMR_EKS'|null $Platform
 */
class GetSystemTablesConfigurationRequest extends Request
{
    /**
     * @param array{Platform?: 'EMR_EC2'|'EMR_SERVERLESS'|'EMR_EKS'|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
