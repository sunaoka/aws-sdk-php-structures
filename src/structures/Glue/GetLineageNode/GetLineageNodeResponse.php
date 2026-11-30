<?php

namespace Sunaoka\Aws\Structures\Glue\GetLineageNode;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $Id
 * @property string $TypeName
 * @property string|null $SourceIdentifier
 * @property \Aws\Api\DateTimeResult|null $EventTimestamp
 * @property string|null $Name
 * @property string|null $Description
 * @property list<Shapes\LineageNodeReference>|null $UpstreamNodes
 * @property list<Shapes\LineageNodeReference>|null $DownstreamNodes
 * @property list<Shapes\LineageForm>|null $FormsOutput
 */
class GetLineageNodeResponse extends Response
{
}
