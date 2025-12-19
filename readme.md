# WP Technical Lead Challenge

## Project Description
This plugin creates a custom system to manage "Projects" and organize them by "Technology". It provides a shortcode to list the latest projects with a main focus on performance and scalability.

## How to Test
1. Activate the plugin.
2. 13 example projects (PHP, React, WordPress) will be automatically imported from the `data/projects.json` file so you don't have to create them manually.
3. To test, you must create a page and add a shortcode like `[latest_projects tech="react"]` or `[latest_projects tech="php"]`.

## Technical Decisions

### Architecture
I built this as a plugin instead of a theme feature, because it ensures that the data (Custom Post Types) is portable. If in the future we want to change the theme, data will not be lost.

### Performance and Cache
To handle the high traffic requirement, I implemented the Transients API.

- The shortcode query is saved in cache for 1 hour.
- **Cache Invalidation Strategy (Cache Busting)**: I added a version variable in the code (`$ui_version`) to the transient key. This allows to invalidate the cache for all users immediately simply by changing the version number, which would help when deploying design changes to avoid showing old layouts.

### Frontend and CSS
I used Tailwind CSS for the interface.

- **Note**: I am loading Tailwind via CDN using `wp_head`. I chose this approach specifically for this test so the styles are seen immediately.
- **Strategy for Production**: In a real environment, I would replace the CDN with a compilation process (PostCSS) to generate a purged and optimized CSS file, reducing the load weight.

### Security
I followed the WordPress Standards. All inputs are sanitized using `sanitize_title` and all outputs are escaped using `esc_html` or `wp_trim_words` to prevent XSS vulnerabilities.

## Scalability Roadmap (High Traffic)
If this plugin needed to scale to millions of visitors, these are the next steps I would take:

1. **Object Caching**: Configure Redis or Memcached and this would move the Transients from the `wp_options` table to RAM memory, making read operations faster.
2. **CDN**: Offload static files (images, CSS, JS) to a provider like Cloudflare.
3. **Database Optimization**: If the projects table grows to hundreds of thousands, we might need custom indexes on the taxonomy relationship tables to speed up filter queries.