<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListDomainAssociationsForAccount\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $TargetUrl
 * @property 'HTTP_301'|'HTTP_302'|'HTTP_307'|'HTTP_308' $StatusCode
 */
class RedirectRouting extends Shape
{
    /**
     * @param array{
     *     TargetUrl: string,
     *     StatusCode: 'HTTP_301'|'HTTP_302'|'HTTP_307'|'HTTP_308'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
