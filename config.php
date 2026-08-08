<?php
/**
 * ZCMS — flat-file content config.
 * Add a new content type by adding an entry to 'types'.
 *   kind 'markdown' => directory of .md files with front-matter
 *   kind 'folder'   => directory of project folders, each containing a *.metadata.json
 */
return [
    'site_name'   => 'ZCOM Studios',
    'site_url'    => 'https://zcomstudios.com', // canonical base for absolute URLs (feed, sitemap, og:*)
    'content_dir' => __DIR__ . '/content',
    'cache_file'  => __DIR__ . '/cache/index.json',
    'types' => [
        'blog'      => ['kind' => 'markdown', 'label' => 'Blog'],
        'tutorials' => ['kind' => 'markdown', 'label' => 'Tutorials'],
        'prompts'   => ['kind' => 'markdown', 'label' => 'Prompts'],
        'portfolio' => ['kind' => 'folder',   'label' => 'Portfolio'],
        'clients'   => ['kind' => 'folder',   'label' => 'Client Sites'],
        'utilities' => ['kind' => 'folder',   'label' => 'Web Utilities', 'layout' => 'rows'],
        'downloads' => ['kind' => 'folder',   'label' => 'Downloads',     'layout' => 'rows'],
        'themes'    => ['kind' => 'folder',   'label' => 'Themes'],
    ],
];
