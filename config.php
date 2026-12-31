<?php
/**
 * ZCMS — site settings and content type registry.
 *
 * 'groups' are the top-level sections of the site (nav, homepage, hub pages).
 * 'types'  are the folders under content/. Add an entry here, create the
 *          matching folder, and it joins the hub page of its 'group'.
 *   kind   'markdown' => directory of .md files with front-matter
 *          'folder'   => directory of folders, each containing a *.metadata.json
 *   layout 'posts' | 'screens' | 'tools' | 'downloads'
 */
return [
    'site_name'   => 'ZCOM Studios',
    'legal_name'  => 'ZCOM Studios LLC',
    'site_url'    => 'https://zcom-studios.com', // canonical base for absolute URLs (feed, sitemap, og:*)
    'email'       => 'dev@zcom-studios.com',
    'description' => 'ZCOM Studios LLC publishes free browser tools, sci-fi interface themes, desktop apps and game development tutorials.',
    'content_dir' => __DIR__ . '/content',
    'cache_file'  => __DIR__ . '/cache/index.json',
    'groups' => [
        'apps'     => ['label' => 'Apps',     'blurb' => 'Tools that run in your browser, and desktop apps to download.'],
        'projects' => ['label' => 'Projects', 'blurb' => 'Interface themes and design work, each with a live demo.'],
        'content'  => ['label' => 'Content',  'blurb' => 'Articles, tutorials and AI prompts from the work itself.'],
    ],
    'types' => [
        'utilities' => ['kind' => 'folder',   'label' => 'Web tools',    'group' => 'apps',     'layout' => 'tools'],
        'downloads' => ['kind' => 'folder',   'label' => 'Downloads',    'group' => 'apps',     'layout' => 'downloads'],
        'themes'    => ['kind' => 'folder',   'label' => 'Themes',       'group' => 'projects', 'layout' => 'screens'],
        'portfolio' => ['kind' => 'folder',   'label' => 'Portfolio',    'group' => 'projects', 'layout' => 'screens'],
        'clients'   => ['kind' => 'folder',   'label' => 'Client sites', 'group' => 'projects', 'layout' => 'screens'],
        'blog'      => ['kind' => 'markdown', 'label' => 'Blog',         'group' => 'content',  'layout' => 'posts'],
        'tutorials' => ['kind' => 'markdown', 'label' => 'Tutorials',    'group' => 'content',  'layout' => 'posts'],
        'prompts'   => ['kind' => 'markdown', 'label' => 'AI prompts',   'group' => 'content',  'layout' => 'posts'],
    ],
];
