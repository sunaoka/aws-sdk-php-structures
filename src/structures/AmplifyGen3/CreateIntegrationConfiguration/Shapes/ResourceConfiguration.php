<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateIntegrationConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property S3Configuration|null $S3
 * @property DsqlConfiguration|null $Dsql
 * @property BedrockConfiguration|null $Bedrock
 * @property CustomConfiguration|null $Custom
 */
class ResourceConfiguration extends Shape
{
    /**
     * @param array{
     *     S3?: S3Configuration|null,
     *     Dsql?: DsqlConfiguration|null,
     *     Bedrock?: BedrockConfiguration|null,
     *     Custom?: CustomConfiguration|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
