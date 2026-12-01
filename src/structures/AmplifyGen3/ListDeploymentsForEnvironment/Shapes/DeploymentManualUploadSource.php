<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListDeploymentsForEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $SourceUploadId
 * @property 'SOURCE_CODE'|'PREBUILT_ARTIFACT' $SourceType
 */
class DeploymentManualUploadSource extends Shape
{
    /**
     * @param array{
     *     SourceUploadId: string,
     *     SourceType: 'SOURCE_CODE'|'PREBUILT_ARTIFACT'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
