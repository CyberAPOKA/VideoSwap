<?php

namespace App\Enums;

enum VideoJobFileType: string
{
    case SOURCE_VIDEO = 'source_video';
    case SOURCE_FACE = 'source_face';
    case OUTPUT_VIDEO = 'output_video';
}

