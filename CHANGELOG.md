# Types

## [2.7.0](https://github.com/mindkomm/types/compare/v2.6.0...v2.7.0) (2026-12-11)


### Features

* Add object-fit option for image columns ([#24](https://github.com/mindkomm/types/issues/24)) ([3af87c9](https://github.com/mindkomm/types/commit/3af87c91427a9770ec619a49b8834a7437b65bf7))
* Add testing ([#19](https://github.com/mindkomm/types/issues/19)) ([6e6f634](https://github.com/mindkomm/types/commit/6e6f6344cc01dd25305678c780a26a105e5935ac))
* Make ACF and custom admin columns sortable ([#18](https://github.com/mindkomm/types/issues/18)) ([44a66f1](https://github.com/mindkomm/types/commit/44a66f1d622247eb07fd3f474670dd5df4b2510d))


### Bug Fixes

* Fix warnings when `args` are not passed ([#21](https://github.com/mindkomm/types/issues/21)) ([730c20e](https://github.com/mindkomm/types/commit/730c20e71ef1b8777fee203856252c4cb21b302f))
* Prevent browsers from caching the post type page redirect indefinitely ([#23](https://github.com/mindkomm/types/issues/23)) ([f8723c3](https://github.com/mindkomm/types/commit/f8723c30015c3404d16e802b239a203c2ceff43a))

## [2.6.0](https://github.com/mindkomm/types/compare/v2.5.9...v2.6.0) (2026-03-31)


### Features

* Use early hook to make loading languges work in all cases ([#16](https://github.com/mindkomm/types/issues/16)) ([db84e81](https://github.com/mindkomm/types/commit/db84e81d198e7c27096d2e1768c69c63e0d14aed)), closes [#14](https://github.com/mindkomm/types/issues/14)


### Bug Fixes

* Correct function name from load_theme_textdomain to load_textdomain ([d68d5a4](https://github.com/mindkomm/types/commit/d68d5a487e541a1a212d8ee5c6c9e7b5146a27b9))

## [2.5.9](https://github.com/mindkomm/types/compare/v2.5.8...v2.5.9) (2026-01-30)


### Bug Fixes

* Fix a bug with sortable columns when a column has no title ([510611b](https://github.com/mindkomm/types/commit/510611bc6d08ef496b818f2ffca58e4806affc51))

## [2.5.8](https://github.com/mindkomm/types/compare/v2.5.7...v2.5.8) (2025-12-12)


### Bug Fixes

* Fix a bug when post types couldn’t be renamed ([4a33bb2](https://github.com/mindkomm/types/commit/4a33bb2634b4f32d2a39524b61830db7b17fa283))

## [2.5.7](https://github.com/mindkomm/types/compare/2.5.6...v2.5.7) (2025-04-23)


### Bug Fixes

* Fix a bug with environments where site_url() is different to home_url() ([#9](https://github.com/mindkomm/types/issues/9)) ([77ee7f7](https://github.com/mindkomm/types/commit/77ee7f75d2e1550093383c42c58225313d37f6d0))
* **i18n:** Update post type labels ([#10](https://github.com/mindkomm/types/issues/10)) ([6d3c6d6](https://github.com/mindkomm/types/commit/6d3c6d64da9a7e2407ba6ce1e5758217e323b5a6))

## 2.5.6 - 2022-10-13

- Fixed return type for label filter.
- Fixed bugs when trying to access column data on columns that are not arrays (e.g. when column is set to `false`).
- Improved default compatibility with custom permalink structure when using the `page_for_archive` option.

## 2.5.5 - 2021-11-30

- Fixed a bug with orderby query parameters that are arrays.

## 2.5.4 - 2020-08-19

- Fixed error notice.

## 2.5.3 - 2020-08-18

- Added a new `column_order` argument for the `admin_columns` option.
- Added a new `image` type for the `admin_columns` option.
- Added a new `custom` type for the `admin_columns` option.
- Fixed a bug when updating the label for a custom post type didn’t work properly.
- Fixed a bug when search for meta for title.

## 2.5.2 - 2020-07-29

- Fixed a bug when wrong translation loaded in admin.
- Fixed a bug when searching for post titles didn’t work in combination with meta value searches.
- Fixed some code style issues (thanks, @szepeviktor).

## 2.5.1 - 2020-07-08

- Fixed a PHP notice.

## 2.5.0 - 2020-07-08

- Fixed `sortable` parameter for the `admin_columns` option. Sorting didn’t work properly before. It should work now.
- Changed default for `sortable` parameter for the `admin_columns` option from `true` to `false`.
- Added new `orderby` parameter for the `admin_columns` option that will be used in combination with the `sortable` parameter.
- Fixed a bug when the `query` option was interfering with sorting queries in post list tables.

## 2.4.4 - 2020-02-11

- Added Dutch translations.
- Added `searchable` option as an option for admin columns to make meta columns searchable.
- Changed default column type for admin columns from `default` to `meta` to be more explicit.

## 2.4.3 - 2019-11-13

This release improves compatibility with multisite environments, especially when working with [MultilingualPress](https://multilingualpress.de/).

- Fixed bug when page archives didn’t work in multilingual multisite environments.
- Fixed bug when proper archive link couldn’t be selected in multisite environment.

## 2.4.2 - 2019-10-17

- Fixed bug when no page was selected for a custom post type archive in `Post_Type_Page_Option`.

## 2.4.1 - 2019-08-05

- Added filter to update the title for the post type archive when using `post_type_archive_title()`.

## 2.4.0 - 2019-06-28

- Added `Post_Type_Page_Option` class, which registers an option to select the page to act as the custom post type archive in the Customizer for you.
- Added `Post_Type_Page_State` class, which adds a post state label to the the pages overview in the admin to recognize pages that act as custom post type archives quicker.

Read more about these functionalities in the [`page_for_archive`](https://github.com/mindkomm/types#page_for_archive) section in the README.

## 2.3.2 - 2019-06-07

- Added edit page link to admin bar for archive pages.

## 2.3.1 - 2019-03-18

- Fixed CSS classes added to parent and ancestor menu items.

## 2.3.0 - 2019-03-06

- Added new `Types\Post_Type_Page` class. This class allows you to define a page that should act as the archive for a Custom Post Type [using the `page_for_archive` option](https://github.com/mindkomm/types#page_for_archive).
- Fixed a bug with an undefined function #2 (Thanks @roylodder). 

## 2.2.3 - 2019-01-17

- Added new post type labels (<https://make.wordpress.org/core/2018/12/05/new-post-type-labels-in-5-0/>).
- Fixed wrong label assignment.

## 2.2.2 - 2018-10-08

- Updated post slug feature to not run when a post is being trashed.
- Fixed bug when a post slug couldn’t be set when a date couldn’t be parsed. When the date can’t be parsed, the post slug won’t be changed.

## 2.2.1 - 2018-09-20

- Fixed bug when certain values didn’t exist yet for a post.

## 2.2.0 - 2018-08-29

- Added better handling of labels by updating the messages displayed in the backend and making it possible to properly translate the labels. This will open up the repository for additional languages.
- Added new function `update()` to update the settings for existing post types and taxonomies.
- Added new function `rename()` to rename existing post types and taxonomies.
- Added option for post types to have separate queries with a `frontend` and `backend` argument for `query`.
- Fixed when a post slug wasn’t updated on first save.

## 2.1.0 - 2018-08-27

- Added new function `admin_columns()` to customize admin columns for already registered post types.
- Added special `thumbnail` column key to display the featured image.
- Added `sortable` option for a column to define whether it’s sortable.

## 2.0.1 - 2018-08-23

- Fixed undefined index notices.

## 2.0.0 - 2018-08-22

- Renamed package from «Custom Types» to just «Types».
- Renamed classes.
- Renamed registration methods.
- Added helper class to customize post slugs when posts are saved.

## 1.1.0 - 2018-08-21

- Added `query` argument to define how posts are queried in the front- and backend.
- Added `admin_columns` argument to define the admin columns that should be displayed.

## 1.0.0 - 2018-02-13

Initial release.
