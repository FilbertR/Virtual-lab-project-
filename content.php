<?php
/**
 * Course content: Physics areas and experiments.
 * The JSON files in /data are the single source of truth, shared with the JavaScript lab.
 */
declare(strict_types=1);

function load_json_data(string $file): array
{
    static $cache = [];
    if (!isset($cache[$file])) {
        $raw = file_get_contents(__DIR__ . '/../data/' . $file);
        $cache[$file] = json_decode($raw === false ? '[]' : $raw, true) ?? [];
    }
    return $cache[$file];
}

function all_areas(): array
{
    return load_json_data('areas.json');
}

function all_experiments(): array
{
    return load_json_data('experiments.json');
}

function find_area(string $slug): ?array
{
    foreach (all_areas() as $a) {
        if ($a['slug'] === $slug) {
            return $a;
        }
    }
    return null;
}

function find_experiment(string $slug): ?array
{
    foreach (all_experiments() as $x) {
        if ($x['slug'] === $slug) {
            return $x;
        }
    }
    return null;
}

function experiments_in_area(string $area): array
{
    return array_values(array_filter(all_experiments(), fn ($x) => $x['area'] === $area));
}
