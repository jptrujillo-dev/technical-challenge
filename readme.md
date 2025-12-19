# WP Technical Lead Challenge

## Project Description
This plugin creates a "Projects" Custom Post Type with a "Technology" Taxonomy. 
It includes a shortcode to display the latest 3 projects using Transients API for better performance.

## Technical Decisions
- **Plugin vs Theme**: I chose a plugin to keep data portable. If the theme changes, the projects remain.
- **Transients API**: To handle high traffic, I implemented caching for 1 hour to reduce database queries.
- **Tailwind CSS**: Used for UI to ensure a modern and responsive design.

## How to Scale (Millions of visitors)
For high-traffic sites, I recommend:
1. Using **Redis or Memcached** as an Object Cache so transients stay in RAM.
2. Implementing a **CDN** (like Cloudflare) for static assets.
3. Using a Load Balancer if the server load is too high.