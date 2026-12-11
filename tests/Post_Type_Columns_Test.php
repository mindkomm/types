<?php

namespace Types\Tests;

use Mantle\Testing\Concerns\Admin_Screen;
use Mantle\Testkit\TestCase;
use Types\Post_Type_Columns;

/**
 * Tests for admin columns in Post_Type_Columns.
 */
class Post_Type_Columns_Test extends TestCase {
	use Admin_Screen;

	/**
	 * Post IDs by title.
	 *
	 * @var int[]
	 */
	private array $posts = [];

	protected function setUp(): void {
		parent::setUp();

		register_post_type( 'book', [ 'public' => true ] );

		// Makes is_admin() true and sets the global $typenow to 'book'.
		set_current_screen( 'edit-book' );

		( new Post_Type_Columns( 'book', [
			'date'        => false,
			'title'       => [
				'sortable' => false,
			],
			'book_author' => [
				'title'      => 'Author',
				'sortable'   => true,
				'searchable' => true,
			],
			'price'       => [
				'title'     => 'Price',
				'sortable'  => true,
				'orderby'   => 'meta_value_num',
				'transform' => fn( $value ) => 'CHF ' . $value,
			],
			'edition'     => [
				'title'    => 'Edition',
				'sortable' => true,
			],
			'acf_rating'  => [
				'title'    => 'Rating',
				'type'     => 'acf',
				'sortable' => true,
			],
			'publisher'   => [
				'title'        => 'Publisher',
				'column_order' => 5,
			],
			'length'      => [
				'title'     => 'Pages',
				'type'      => 'custom',
				'sortable'  => true,
				'meta_key'  => 'page_count',
				'orderby'   => 'meta_value_num',
				'transform' => fn( $value ) => $value . ' pages',
			],
			'length_callback' => [
				'title'    => 'Pages callback',
				'type'     => 'custom',
				// Not sortable, because there’s no meta key.
				'sortable' => true,
				'value'    => fn( $post_id ) => get_post_meta( $post_id, 'page_count', true ) . ' pages',
			],
			'imprint'         => [
				'title'      => 'Imprint',
				'meta_key'   => 'publisher',
				'sortable'   => true,
				'searchable' => true,
			],
			'page_count'      => [
				'title'    => 'Page count',
				'type'     => 'custom',
				'sortable' => true,
				'orderby'  => 'meta_value_num',
			],
		] ) )->init();

		$books = [
			'Dune'        => [
				'book_author' => 'Frank Herbert',
				'price'       => '12.9',
				'publisher'   => 'Chilton',
				'page_count'  => '9',
				'edition'     => '10',
				'acf_rating'  => '3',
			],
			'Neuromancer' => [
				'book_author' => 'William Gibson',
				'price'       => '9.5',
				'publisher'   => 'Ace',
				'page_count'  => '271',
				'edition'     => '2',
				'acf_rating'  => '1',
			],
			'Hyperion'    => [
				'book_author' => 'Dan Simmons',
				'price'       => '105',
				'publisher'   => 'Doubleday',
				'page_count'  => '105',
				'edition'     => '9',
				'acf_rating'  => '2',
			],
		];

		$days = 0;

		foreach ( $books as $title => $meta ) {
			$this->posts[ $title ] = static::factory()->post->create( [
				'post_type'  => 'book',
				'post_title' => $title,
				'post_date'  => gmdate( 'Y-m-d H:i:s', strtotime( '-' . $days++ . ' days' ) ),
				'meta_input' => $meta,
			] );
		}
	}

	/**
	 * Runs a query as the main query of the post list in the admin.
	 *
	 * @param array $args Query arguments.
	 * @return string[] Post titles in the order they were returned.
	 */
	protected function query_titles( array $args ): array {
		$query = new \WP_Query();

		// phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		$GLOBALS['wp_the_query'] = $query;

		$posts = $query->query( array_merge( [
			'post_type'      => 'book',
			'posts_per_page' => -1,
		], $args ) );

		return wp_list_pluck( $posts, 'post_title' );
	}

	public function test_columns(): void {
		$columns = apply_filters( 'manage_edit-book_columns', [
			'cb'    => '<input type="checkbox" />',
			'title' => 'Title',
			'date'  => 'Date',
		] );

		$this->assertSame(
			[
				'cb',
				'publisher',
				'title',
				'book_author',
				'price',
				'edition',
				'acf_rating',
				'length',
				'length_callback',
				'imprint',
				'page_count',
			],
			array_keys( $columns )
		);
		$this->assertSame( 'Author', $columns['book_author'] );
	}

	public function test_sortable_columns(): void {
		$sortable = apply_filters( 'manage_edit-book_sortable_columns', [] );

		$this->assertArrayHasKey( 'book_author', $sortable );
		$this->assertArrayHasKey( 'price', $sortable );
		$this->assertArrayHasKey( 'edition', $sortable );
		$this->assertArrayHasKey( 'acf_rating', $sortable );
		$this->assertArrayHasKey( 'length', $sortable );
		$this->assertArrayHasKey( 'imprint', $sortable );
		$this->assertArrayHasKey( 'page_count', $sortable );
		$this->assertArrayNotHasKey( 'publisher', $sortable );
		$this->assertArrayNotHasKey( 'length_callback', $sortable );
	}

	public function test_sortable_false_removes_existing_sortable_column(): void {
		$sortable = apply_filters( 'manage_edit-book_sortable_columns', [
			'title' => 'title',
		] );

		$this->assertArrayNotHasKey( 'title', $sortable );
	}

	public function test_sort_by_meta_column(): void {
		$this->assertSame( [ 'Hyperion', 'Dune', 'Neuromancer' ], $this->query_titles( [
			'orderby' => 'book_author',
			'order'   => 'ASC',
		] ) );

		$this->assertSame( [ 'Neuromancer', 'Dune', 'Hyperion' ], $this->query_titles( [
			'orderby' => 'book_author',
			'order'   => 'DESC',
		] ) );
	}

	public function test_sort_by_numeric_meta_column(): void {
		$this->assertSame( [ 'Neuromancer', 'Dune', 'Hyperion' ], $this->query_titles( [
			'orderby' => 'price',
			'order'   => 'ASC',
		] ) );

		$this->assertSame( [ 'Hyperion', 'Dune', 'Neuromancer' ], $this->query_titles( [
			'orderby' => 'price',
			'order'   => 'DESC',
		] ) );
	}

	public function test_sort_by_numeric_meta_column_keeps_decimals(): void {
		$query = new \WP_Query();

		// phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		$GLOBALS['wp_the_query'] = $query;

		$query->query( [
			'post_type' => 'book',
			'orderby'   => 'price',
			'order'     => 'ASC',
		] );

		/*
		 * The tests run on SQLite, which handles these casts differently than MySQL. That’s why we
		 * check the cast in the query instead of the order of the posts.
		 */
		$this->assertStringContainsString( 'AS DECIMAL(20,6)', $query->request );
		$this->assertStringNotContainsString( 'AS SIGNED', $query->request );
	}

	public function test_sort_by_acf_column(): void {
		$this->assertSame( [ 'Neuromancer', 'Hyperion', 'Dune' ], $this->query_titles( [
			'orderby' => 'acf_rating',
			'order'   => 'ASC',
		] ) );
	}

	public function test_sort_by_custom_column_meta_key(): void {
		$this->assertSame( [ 'Dune', 'Hyperion', 'Neuromancer' ], $this->query_titles( [
			'orderby' => 'length',
			'order'   => 'ASC',
		] ) );
	}

	public function test_sort_keeps_posts_without_the_meta_key(): void {
		static::factory()->post->create( [
			'post_type'  => 'book',
			'post_title' => 'The Left Hand of Darkness',
		] );

		$this->assertEqualsCanonicalizing(
			[ 'Dune', 'Neuromancer', 'Hyperion', 'The Left Hand of Darkness' ],
			$this->query_titles( [
				'orderby' => 'price',
				'order'   => 'ASC',
			] )
		);
	}

	public function test_sort_by_meta_column_meta_key(): void {
		// Publishers: Ace (Neuromancer), Chilton (Dune), Doubleday (Hyperion).
		$this->assertSame( [ 'Neuromancer', 'Dune', 'Hyperion' ], $this->query_titles( [
			'orderby' => 'imprint',
			'order'   => 'ASC',
		] ) );
	}

	public function test_sort_by_custom_column_defaults_to_column_name_as_meta_key(): void {
		// Page counts: Dune 9, Hyperion 105, Neuromancer 271.
		$this->assertSame( [ 'Dune', 'Hyperion', 'Neuromancer' ], $this->query_titles( [
			'orderby' => 'page_count',
			'order'   => 'ASC',
		] ) );
	}

	public function test_custom_column_with_value_callback_and_without_meta_key_is_not_sorted(): void {
		$query = new \WP_Query();

		// phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		$GLOBALS['wp_the_query'] = $query;

		$query->query( [
			'post_type' => 'book',
			'orderby'   => 'length_callback',
		] );

		$this->assertStringNotContainsString( 'length_callback', $query->request );
		$this->assertStringNotContainsString( 'postmeta', $query->request );
	}

	public function test_sort_groups_posts_without_the_meta_key(): void {
		// Posts without an author, but with other meta values that sort before and after the authors.
		foreach ( [ 'No author A' => 'Aaa', 'No author Z' => 'Zzz' ] as $title => $publisher ) {
			static::factory()->post->create( [
				'post_type'  => 'book',
				'post_title' => $title,
				'meta_input' => [
					'publisher' => $publisher,
				],
			] );
		}

		$titles = $this->query_titles( [
			'orderby' => 'book_author',
			'order'   => 'ASC',
		] );

		$this->assertEqualsCanonicalizing( [ 'No author A', 'No author Z' ], array_slice( $titles, 0, 2 ) );
		$this->assertSame( [ 'Hyperion', 'Dune', 'Neuromancer' ], array_slice( $titles, 2 ) );

		$titles = $this->query_titles( [
			'orderby' => 'book_author',
			'order'   => 'DESC',
		] );

		$this->assertSame( [ 'Neuromancer', 'Dune', 'Hyperion' ], array_slice( $titles, 0, 3 ) );
		$this->assertEqualsCanonicalizing( [ 'No author A', 'No author Z' ], array_slice( $titles, 3 ) );
	}

	public function test_sort_by_meta_column_sorts_numbers_as_strings_by_default(): void {
		// '10' < '2' < '9' when compared as strings.
		$this->assertSame( [ 'Dune', 'Neuromancer', 'Hyperion' ], $this->query_titles( [
			'orderby' => 'edition',
			'order'   => 'ASC',
		] ) );
	}

	public function test_sort_by_meta_column_with_pagination(): void {
		$args = [
			'orderby'        => 'price',
			'order'          => 'ASC',
			'posts_per_page' => 2,
		];

		$this->assertSame( [ 'Neuromancer', 'Dune' ], $this->query_titles( $args ) );
		$this->assertSame( [ 'Hyperion' ], $this->query_titles( $args + [ 'paged' => 2 ] ) );
	}

	public function test_sort_only_applies_to_the_post_type_screen(): void {
		register_post_type( 'movie' );
		set_current_screen( 'edit-movie' );

		$query = new \WP_Query();

		// phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		$GLOBALS['wp_the_query'] = $query;

		$query->query( [
			'post_type' => 'movie',
			'orderby'   => 'price',
		] );

		$this->assertStringNotContainsString( 'price', $query->request );
	}

	public function test_secondary_query_is_not_sorted(): void {
		$query = new \WP_Query( [
			'post_type' => 'book',
			'orderby'   => 'price',
		] );

		$this->assertStringNotContainsString( 'price', $query->request );
	}

	public function test_search_meta_column(): void {
		$this->assertSame( [ 'Neuromancer' ], $this->query_titles( [ 's' => 'Gibson' ] ) );
	}

	public function test_search_meta_column_meta_key(): void {
		$this->assertSame( [ 'Neuromancer' ], $this->query_titles( [ 's' => 'Ace' ] ) );
	}

	public function test_search_also_matches_title(): void {
		$this->assertSame( [ 'Dune' ], $this->query_titles( [ 's' => 'Dune' ] ) );
	}

	public function test_search_is_kept_when_sorting(): void {
		$this->assertSame( [ 'Neuromancer' ], $this->query_titles( [
			's'       => 'Gibson',
			'orderby' => 'price',
			'order'   => 'ASC',
		] ) );
	}

	public function test_search_is_kept_when_sorting_and_sort_meta_is_missing(): void {
		static::factory()->post->create( [
			'post_type'  => 'book',
			'post_title' => 'Unpriced Neuromancer',
			'meta_input' => [
				'book_author' => 'William Gibson',
			],
		] );

		$this->assertEqualsCanonicalizing(
			[ 'Neuromancer', 'Unpriced Neuromancer' ],
			$this->query_titles( [
				's'       => 'Gibson',
				'orderby' => 'price',
				'order'   => 'ASC',
			] )
		);
	}

	public function test_meta_column_content_with_transform(): void {
		$this->expectOutputString( 'CHF 12.9' );

		do_action( 'manage_book_posts_custom_column', 'price', $this->posts['Dune'] );
	}

	public function test_custom_column_content(): void {
		$this->expectOutputString( '271 pages' );

		do_action( 'manage_book_posts_custom_column', 'length_callback', $this->posts['Neuromancer'] );
	}

	public function test_custom_column_content_uses_meta_key_and_transform(): void {
		$this->expectOutputString( '271 pages' );

		do_action( 'manage_book_posts_custom_column', 'length', $this->posts['Neuromancer'] );
	}

	public function test_image_columns_object_fit(): void {
		$post_id = $this->posts['Dune'];
		$attachment_id = wp_insert_attachment( [
			'post_mime_type' => 'image/jpeg',
			'guid'           => 'http://example.org/image.jpg',
		] );
		update_post_meta( $attachment_id, '_wp_attached_file', 'image.jpg' );
		update_post_meta( $post_id, '_thumbnail_id', $attachment_id );
		update_post_meta( $post_id, 'profile_image', $attachment_id );

		foreach ( [ null, false, 'contain', 'cover', 'fill', 'none', 'scale-down' ] as $object_fit ) {
			$args = [ 'width' => 100, 'height' => 50 ];
			if ( null !== $object_fit ) {
				$args['object_fit'] = $object_fit;
			}

			$columns = new Post_Type_Columns( 'book', [
				'thumbnail'     => $args,
				'profile_image' => $args + [ 'type' => 'image' ],
			] );

			foreach ( [ 'thumbnail', 'profile_image' ] as $column_name ) {
				ob_start();
				$columns->column_content( $column_name, $post_id );
				$output = ob_get_clean();

				$styles = 'width:100px;height:50px;';
				if ( 'profile_image' === $column_name ) {
					$styles = 'max-width: 100%;' . $styles;
				}
				if ( is_string( $object_fit ) ) {
					$styles .= 'object-fit:' . $object_fit . ';';
				}
				$this->assertStringContainsString( ' style="' . $styles . '"', $output );
				$this->assertStringContainsString( '<img src="', $output );
			}
		}

		$columns = new Post_Type_Columns( 'book', [
			'thumbnail'     => true,
			'profile_image' => [ 'type' => 'image' ],
		] );
		foreach ( [
			'thumbnail'     => 'width:80px;height:80px;',
			'profile_image' => 'max-width: 100%;',
		] as $column_name => $styles ) {
			ob_start();
			$columns->column_content( $column_name, $post_id );
			$output = ob_get_clean();
			$this->assertStringContainsString( ' style="' . $styles . '"', $output );
		}
	}

	public function test_image_columns_ignore_invalid_object_fit(): void {
		$post_id       = $this->posts['Dune'];
		$attachment_id = wp_insert_attachment( [
			'post_mime_type' => 'image/jpeg',
			'guid'           => 'http://example.org/image.jpg',
		] );
		update_post_meta( $attachment_id, '_wp_attached_file', 'image.jpg' );
		update_post_meta( $post_id, '_thumbnail_id', $attachment_id );
		update_post_meta( $post_id, 'profile_image', $attachment_id );

		$columns = new Post_Type_Columns( 'book', [
			'thumbnail'     => [ 'object_fit' => 'Cover' ],
			'profile_image' => [
				'type'       => 'image',
				'object_fit' => 'stretch',
			],
		] );

		foreach ( [ 'thumbnail', 'profile_image' ] as $column_name ) {
			ob_start();
			$columns->column_content( $column_name, $post_id );
			$output = ob_get_clean();

			$this->assertStringContainsString( '<img src="', $output );
			$this->assertStringNotContainsString( 'object-fit', $output );
		}
	}

	public function test_meta_column_content_uses_meta_key(): void {
		$this->expectOutputString( 'Ace' );

		do_action( 'manage_book_posts_custom_column', 'imprint', $this->posts['Neuromancer'] );
	}

	public function test_custom_column_content_defaults_to_column_name_as_meta_key(): void {
		$this->expectOutputString( '271' );

		do_action( 'manage_book_posts_custom_column', 'page_count', $this->posts['Neuromancer'] );
	}
}
