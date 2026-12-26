<?php

namespace App\Contracts;

use App\Models\Media;

/**
 * Implemented by models whose uploads must not be publicly reachable.
 *
 * HasMedia stores these uploads on the private disk. The owning module supplies an
 * authorized route that serves the file.
 */
interface HasPrivateMedia
{
    /** URL of the authorized route. Must not query the database: it runs once per listed row. */
    public static function privateMediaUrl(Media $media): string;
}
