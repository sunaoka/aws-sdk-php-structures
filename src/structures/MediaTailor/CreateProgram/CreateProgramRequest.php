<?php

namespace Sunaoka\Aws\Structures\MediaTailor\CreateProgram;

use Sunaoka\Aws\Structures\Request;

/**
 * @property list<Shapes\AdBreak>|null $AdBreaks
 * @property string $ChannelName
 * @property string|null $LiveSourceName
 * @property string $ProgramName
 * @property Shapes\ScheduleConfiguration $ScheduleConfiguration
 * @property string $SourceLocationName
 * @property string|null $VodSourceName
 * @property list<Shapes\AudienceMedia>|null $AudienceMedia
 * @property Shapes\Scte35Markers|null $Scte35Markers
 * @property array<string, string>|null $Tags
 */
class CreateProgramRequest extends Request
{
    /**
     * @param array{
     *     AdBreaks?: list<Shapes\AdBreak>|null,
     *     ChannelName: string,
     *     LiveSourceName?: string|null,
     *     ProgramName: string,
     *     ScheduleConfiguration: Shapes\ScheduleConfiguration,
     *     SourceLocationName: string,
     *     VodSourceName?: string|null,
     *     AudienceMedia?: list<Shapes\AudienceMedia>|null,
     *     Scte35Markers?: Shapes\Scte35Markers|null,
     *     Tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
