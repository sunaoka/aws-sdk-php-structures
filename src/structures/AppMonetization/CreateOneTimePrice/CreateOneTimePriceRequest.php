<?php

namespace Sunaoka\Aws\Structures\AppMonetization\CreateOneTimePrice;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property Shapes\OneTimePriceDefinition $definition
 * @property string|null $clientToken
 * @property array<string, string>|null $tags
 */
class CreateOneTimePriceRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     definition: Shapes\OneTimePriceDefinition,
     *     clientToken?: string|null,
     *     tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
