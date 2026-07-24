<?php

if (! function_exists('versioned_asset')) {
    function versioned_asset(string $path): string
    {
        $version = @filemtime(public_path($path)) ?: time();

        return asset($path).'?v='.$version;
    }
}
