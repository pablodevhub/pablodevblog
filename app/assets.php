<?php

declare(strict_types=1);

const ASSET_ROOT = 'assets';

function assetPath(string $file): string
{
    return '/' . ASSET_ROOT . '/' . $file;
}

function assetFile(string $file): string
{
    return dirname(__DIR__) . '/public' . assetPath($file);
}

function contentAssetDirectory(array $entry): string
{
    $folder = $entry['section'] === 'blog-tecnico' ? 'blog' : $entry['section'];
    return $folder . '/' . $entry['id'];
}

function contentAsset(array $entry, string $file): string
{
    return contentAssetDirectory($entry) . '/' . $file;
}

function isPublicAsset(string $file): bool
{
    return preg_match(
        '~^(?:[a-z0-9][a-z0-9-]*/)*[a-zA-Z0-9_-][a-zA-Z0-9._-]*\.(?:avif|css|gif|ico|jpe?g|js|png|svg|txt|webp|woff2|zip|pdf|xlsx|docx|csv)$~D',
        $file,
    ) === 1;
}
