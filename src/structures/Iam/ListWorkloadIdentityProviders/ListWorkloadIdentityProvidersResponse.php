<?php

namespace Sunaoka\Aws\Structures\Iam\ListWorkloadIdentityProviders;

use Sunaoka\Aws\Structures\Response;

/**
 * @property list<Shapes\WorkloadIdentityProviderListEntry> $WorkloadIdentityProviders
 * @property bool|null $IsTruncated
 * @property string|null $Marker
 */
class ListWorkloadIdentityProvidersResponse extends Response
{
}
