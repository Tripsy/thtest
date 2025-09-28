<?php

declare(strict_types=1);

namespace ThinkHuge\Enums;

use ThinkHuge\Enums\Traits\EnumTrait;

enum ContentType: string
{
    use EnumTrait;

    case JSON = 'application/json';
    case HTML = 'text/html';
    case XML = 'application/xml';
    case TEXT = 'text/plain';
    case CSV = 'text/csv';
    case JAVASCRIPT = 'application/javascript';
    case CSS = 'text/css';
    case PDF = 'application/pdf';
    case PNG = 'image/png';
    case JPEG = 'image/jpeg';
    case GIF = 'image/gif';
    case SVG = 'image/svg+xml';
    case FORM_URLENCODED = 'application/x-www-form-urlencoded';
    case MULTIPART_FORM = 'multipart/form-data';
    case OCTET_STREAM = 'application/octet-stream';
}
