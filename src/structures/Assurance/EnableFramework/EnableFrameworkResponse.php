<?php

namespace Sunaoka\Aws\Structures\Assurance\EnableFramework;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $environment
 * @property string $framework
 * @property string|null $frameworkVersion
 * @property string $project
 * @property 'MANAGED'|'CUSTOM' $type
 * @property 'SCHEDULED'|'CONTINUOUS'|null $assessmentMode
 */
class EnableFrameworkResponse extends Response
{
}
