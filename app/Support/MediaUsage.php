<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class MediaUsage
{
    /** [table, column holding the image path, column used as a label, label text] */
    public const COLUMNS = [
        ['service_categories', 'image', 'name', 'Service category'],
        ['services', 'image', 'name', 'Service'],
        ['industries', 'image', 'name', 'Industry'],
        ['brands', 'logo', 'name', 'Brand logo'],
        ['clients', 'logo', 'name', 'Client logo'],
        ['projects', 'thumbnail', 'title', 'Project thumbnail'],
        ['testimonials', 'photo', 'author_name', 'Testimonial photo'],
        ['team_members', 'photo', 'name', 'Team photo'],
        ['blogs', 'featured_image', 'title', 'Blog image'],
        ['events', 'image', 'title', 'Event image'],
        ['seo_settings', 'og_image', 'page_key', 'SEO share image'],
        ['courses', 'thumbnail', 'title', 'Course thumbnail'],
    ];

    /** Long text fields where an image link may have been written inside the content. */
    public const TEXT_COLUMNS = [
        ['service_categories', 'description', 'name', 'Service category'],
        ['services', 'description', 'name', 'Service'],
        ['industries', 'description', 'name', 'Industry'],
        ['brands', 'description', 'name', 'Brand'],
        ['projects', 'description', 'title', 'Project'],
        ['projects', 'case_study', 'title', 'Project case study'],
        ['projects', 'results', 'title', 'Project results'],
        ['blogs', 'content', 'title', 'Blog post'],
        ['events', 'description', 'title', 'Event'],
        ['pages', 'content', 'title', 'Page'],
        ['locations', 'content', 'name', 'Location'],
        ['courses', 'overview', 'title', 'Course overview'],
        ['courses', 'syllabus', 'title', 'Course syllabus'],
    ];

    /** Human-readable list of every place this image path is used. Empty = safe to delete. */
    public static function find(string $path): array
    {
        $found = [];

        foreach (self::COLUMNS as [$table, $column, $name, $label]) {
            foreach (DB::table($table)->where($column, $path)->pluck($name) as $item) {
                $found[] = "{$label}: {$item}";
            }
        }

        $like = '%' . addcslashes($path, '%_\\') . '%';

        foreach (self::TEXT_COLUMNS as [$table, $column, $name, $label]) {
            foreach (DB::table($table)->where($column, 'like', $like)->pluck($name) as $item) {
                $found[] = "{$label} content: {$item}";
            }
        }

        return array_values(array_unique($found));
    }

    /** Point every use of the old path to the new path, so no image link ever breaks. */
    public static function repoint(string $old, string $new): void
    {
        foreach (self::COLUMNS as [$table, $column]) {
            DB::table($table)->where($column, $old)->update([$column => $new]);
        }

        $like = '%' . addcslashes($old, '%_\\') . '%';

        foreach (self::TEXT_COLUMNS as [$table, $column]) {
            // Table and column names come from the constants above, never from user input.
            DB::update(
                "UPDATE `{$table}` SET `{$column}` = REPLACE(`{$column}`, ?, ?) WHERE `{$column}` LIKE ?",
                [$old, $new, $like]
            );
        }
    }
}
