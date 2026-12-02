<?php

namespace Sunaoka\Aws\Structures\Iam\DisableOrganizationsRootSessions;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $OrganizationId
 * @property list<'RootCredentialsManagement'|'RootSessions'|'OrganizationIamResources'>|null $EnabledFeatures
 */
class DisableOrganizationsRootSessionsResponse extends Response
{
}
