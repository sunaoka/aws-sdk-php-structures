<?php

namespace Sunaoka\Aws\Structures\Iam\ListOrganizationsFeatures;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $OrganizationId
 * @property list<'RootCredentialsManagement'|'RootSessions'|'OrganizationIamResources'>|null $EnabledFeatures
 */
class ListOrganizationsFeaturesResponse extends Response
{
}
