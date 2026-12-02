<?php

namespace Sunaoka\Aws\Structures\Iam\EnableOrganizationsRootSessions;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $OrganizationId
 * @property list<'RootCredentialsManagement'|'RootSessions'|'OrganizationIamResources'>|null $EnabledFeatures
 */
class EnableOrganizationsRootSessionsResponse extends Response
{
}
