<?php

namespace Sunaoka\Aws\Structures\Ec2\GetAwsOrganizationsFeatureState;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'image-organization-path-stamping' $Feature
 * @property bool|null $DryRun
 */
class GetAwsOrganizationsFeatureStateRequest extends Request
{
    /**
     * @param array{
     *     Feature: 'image-organization-path-stamping',
     *     DryRun?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
