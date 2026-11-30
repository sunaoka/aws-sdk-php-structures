<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\GetExtension\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $id
 * @property string $displayName
 * @property string $description
 * @property bool|null $required
 * @property string|null $activeWhen
 * @property SettingDefinition $definition
 */
class Setting extends Shape
{
    /**
     * @param array{
     *     id: string,
     *     displayName: string,
     *     description: string,
     *     required?: bool|null,
     *     activeWhen?: string|null,
     *     definition: SettingDefinition
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
