<?php

namespace Sunaoka\Aws\Structures\Ec2\EnableAwsOrganizationsManagement;

use Sunaoka\Aws\Structures\Request;

/**
 * @property bool|null $DryRun
 * @property list<'image-organization-path-stamping'>|null $Features
 */
class EnableAwsOrganizationsManagementRequest extends Request
{
    /**
     * @param array{
     *     DryRun?: bool|null,
     *     Features?: list<'image-organization-path-stamping'>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
