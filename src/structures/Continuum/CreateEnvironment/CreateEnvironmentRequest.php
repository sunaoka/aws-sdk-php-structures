<?php

namespace Sunaoka\Aws\Structures\Continuum\CreateEnvironment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $name
 * @property Shapes\CreateEnvironmentConfiguration|null $configuration
 * @property array<string, string>|null $tags
 */
class CreateEnvironmentRequest extends Request
{
    /**
     * @param array{
     *     name: string,
     *     configuration?: Shapes\CreateEnvironmentConfiguration|null,
     *     tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
