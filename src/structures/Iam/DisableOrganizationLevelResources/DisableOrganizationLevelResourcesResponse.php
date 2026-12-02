<?php

namespace Sunaoka\Aws\Structures\Iam\DisableOrganizationLevelResources;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $OrganizationId
 * @property list<'RootCredentialsManagement'|'RootSessions'|'OrganizationIamResources'>|null $EnabledFeatures
 */
class DisableOrganizationLevelResourcesResponse extends Response
{
}
