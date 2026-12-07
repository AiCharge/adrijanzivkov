<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * Points images in rich content that still link to the site's old /storage folder
 * (for example http://adrijanzivkov.org/storage/photo.jpg) to where the file is kept now.
 * When the content is saved again from the admin, the new links are stored.
 */
class StoredFileLinks implements CastsAttributes
{
    private const string OLD_LINK = '~(src=["\'])(?:https?://(?:www\.)?adrijanzivkov\.org)?/storage/([^"\'?#]+)~i';

    /**
     * Cast the given value.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if (! is_string($value) || ! str_contains($value, '/storage/')) {
            return $value;
        }

        return preg_replace_callback(
            self::OLD_LINK,
            fn (array $match): string => $match[1].Storage::url(rawurldecode($match[2])),
            $value,
        );
    }

    /**
     * Prepare the given value for storage.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        return $value;
    }
}
