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
        'blog'      => ['kind' => 'markdown', 'label' => 'Blog',          'group' => 'Writing'],
        'tutorials' => ['kind' => 'markdown', 'label' => 'Tutorials',     'group' => 'Writing'],
        'prompts'   => ['kind' => 'markdown', 'label' => 'Prompts',       'group' => 'Writing'],
        'portfolio' => ['kind' => 'folder',   'label' => 'Portfolio',     'group' => 'Work'],
        'clients'   => ['kind' => 'folder',   'label' => 'Client Sites',  'group' => 'Work'],
        'themes'    => ['kind' => 'folder',   'label' => 'Themes',        'group' => 'Work'],
        'utilities' => ['kind' => 'folder',   'label' => 'Web Utilities', 'group' => 'Tools', 'layout' => 'rows'],
        'downloads' => ['kind' => 'folder',   'label' => 'Downloads',     'group' => 'Tools', 'layout' => 'rows'],
    ],
];
