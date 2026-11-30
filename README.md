# Dark Mode Switcher

A small WordPress plugin that adds a light/dark toggle as the last item of the `core/navigation` block.

- Preference is stored in `localStorage` (`sejas-theme`), default light.
- An inline guard in `wp_head` applies the saved mode before paint (no flash).
- Dark mode sets `html.dark`, which overrides the theme's `--wp--preset--color--*` variables.
- Toggle labels in English or Spanish based on the site locale.

Built for the `sejas` block theme (sejas.blog / sejas.es): the dark palette in
`assets/css/dark-mode-switcher.css` maps that theme's five preset colors. On another
theme, adjust those variables to match its palette.

Requires WordPress 6.0+ and PHP 8.0+. License: GPL v2 or later.
