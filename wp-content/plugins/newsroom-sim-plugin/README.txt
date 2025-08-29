=== NewsroomSim Plugin ===
Contributors: chatgpt
Requires at least: 5.0
Tested up to: 6.6
Stable tag: 1.0.0
License: GPLv2 or later

This plugin packages your legacy PHP/HTML site into WordPress.

== Features ==
* Admin menu with shortcuts to detected admin-like legacy pages
* Shortcode: [newsroomsim page="relative/path.php"]
* Asset URLs auto-rewritten to the plugin's /assets/ folder

== Usage ==
1. Upload and activate this plugin (Plugins → Add New → Upload Plugin).
2. Admin: Use "NewsroomSim" menu items to access dashboard/admin pages.
3. Front-end: Create a WordPress Page and insert: [newsroomsim page="NewsroomSim/index.php"] (adjust path).
4. All original files live in /legacy/. You can update them if needed.
