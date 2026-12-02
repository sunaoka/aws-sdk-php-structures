<?php

namespace Sunaoka\Aws\Structures\Iam\EnableOrganizationLevelResources;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $OrganizationId
 * @property list<'RootCredentialsManagement'|'RootSessions'|'OrganizationIamResources'>|null $EnabledFeatures
 */
class EnableOrganizationLevelResourcesResponse extends Response
{
}
