<?php

namespace Sunaoka\Aws\Structures\MediaPackageV2\UpdateOriginEndpoint\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'SEPARATE'|'COMBINED_WITH_TIMESTAMP'|null $SampleAesAudioSetupInformationTag
 */
class TsId3Configuration extends Shape
{
    /**
     * @param array{SampleAesAudioSetupInformationTag?: 'SEPARATE'|'COMBINED_WITH_TIMESTAMP'|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
