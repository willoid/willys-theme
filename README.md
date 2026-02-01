# Willy's Theme

A simple showcase theme for WordPress.

## Features

- **Clean Code**: Well-organized, commented, and follows WordPress coding standards
- **Responsive Design**: Mobile-first approach with modern CSS
- **Custom Navigation**: Support for primary and footer menus
- **Widget Areas**: Sidebar and 3 footer widget areas
- **Theme Customizer**: Options for colors, footer text, and more
- **Translation Ready**: Full i18n support with text domain
- **Block Editor Support**: Wide/full alignment, custom editor styles
- **SEO Friendly**: Semantic HTML5 markup
- **Accessibility Ready**: Proper ARIA labels and keyboard navigation

## Installation

1. Upload the `developer-theme` folder to `/wp-content/themes/`
2. Activate the theme through **Appearance > Themes**
3. Set up your menus under **Appearance > Menus**
4. Add widgets under **Appearance > Widgets**
5. Customize the theme under **Appearance > Customize**

## Template Files

| File | Purpose |
|------|---------|
| `style.css` | Theme declaration + all styles |
| `functions.php` | Theme setup, menus, widgets, customizer |
| `index.php` | Main blog template |
| `single.php` | Single post template |
| `page.php` | Page template |
| `archive.php` | Category/tag/date archives |
| `search.php` | Search results |
| `404.php` | Error page |
| `header.php` | Site header |
| `footer.php` | Site footer |
| `sidebar.php` | Widget sidebar |
| `comments.php` | Comments display |
| `searchform.php` | Custom search form |

## Customizer Options

- **Primary Color**: Change the accent color throughout the site
- **Footer Copyright**: Custom footer text
- **Show Sidebar on Posts**: Toggle sidebar visibility
- **Show Author Bio**: Toggle author box on posts

## Widget Areas

1. **Sidebar** - Displayed on blog and archive pages
2. **Footer 1** - Left footer column
3. **Footer 2** - Middle footer column
4. **Footer 3** - Right footer column

## Custom Template Tags

Available in `functions.php`:

- `developer_theme_posted_on()` - Print post date
- `developer_theme_posted_by()` - Print author
- `developer_theme_categories()` - Print categories
- `developer_theme_comment_count()` - Print comment count
- `developer_theme_has_sidebar()` - Check if sidebar should display

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## Requirements

- WordPress 5.0+
- PHP 7.4+

## Changelog

### 1.0.0
- Initial release

## Author

Willy - Full Stack Developer

## License

GPL v2 or later
