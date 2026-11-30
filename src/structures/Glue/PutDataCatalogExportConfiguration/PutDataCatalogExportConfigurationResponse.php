<?php

namespace Sunaoka\Aws\Structures\Glue\PutDataCatalogExportConfiguration;

use Sunaoka\Aws\Structures\Response;

/**
 * @property Shapes\S3TablesConfiguration|null $S3TablesConfiguration
 * @property Shapes\AssetsExport|null $Assets
 * @property Shapes\LineageExport|null $Lineage
 * @property Shapes\DataQualityExport|null $DataQuality
 */
class PutDataCatalogExportConfigurationResponse extends Response
{
}
