<?php
/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://flaviowaser.ch
 * @since      1.0.0
 *
 * @package    SWFL
 * @subpackage SWFL_Plugin/public
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    SWFL
 * @subpackage SWFL_Plugin/public
 * @author     Flavio Waser <kontakt@flawas.ch>
 */
class SWFL_Public {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Every shortcode of the plugin, by tag, with the name of its callback.
	 *
	 * The single list both for registering the shortcodes and for detecting them in the post content.
	 *
	 * @since 2.1.3
	 * @var   array<string, string>
	 */
	const SHORTCODES = array(
		'swfl-club-teams'         => 'get_club_teams_func',
		'swfl-club-games'         => 'get_club_games_func',
		'swfl-team-games'         => 'get_team_games_func',
		'swfl-clubs'              => 'get_clubs_func',
		'swfl-calendars'          => 'get_calendars_func',
		'swfl-cups'               => 'get_cups_func',
		'swfl-groups'             => 'get_groups_func',
		'swfl-teams'              => 'get_teams_func',
		'swfl-rankings'           => 'get_rankings_func',
		'swfl-player'             => 'get_player_func',
		'swfl-national-players'   => 'get_national_players_func',
		'swfl-topscorers'         => 'get_topscorers_func',
		'swfl-game-events'        => 'get_game_events_func',
		'swfl-league-games'       => 'get_league_games_func',
		'swfl-club-team-games'    => 'get_club_team_games_func',
		'swfl-mobiliar-topscorer' => 'get_mobiliar_topscorer_func',
		'swfl-next-game'          => 'get_next_game_func',
		'swfl-last-result'        => 'get_last_result_func',
	);

	/**
	 * The public styles and scripts, enqueued when a shortcode renders.
	 *
	 * @since 2.1.3
	 * @var   SWFL_Public_Assets|null
	 */
	private $assets;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @since    2.1.3 Added the $assets parameter.
	 * @param string                  $plugin_name The name of the plugin.
	 * @param string                  $version     The version of this plugin.
	 * @param SWFL_Public_Assets|null $assets      Optional. The public assets, enqueued when a shortcode renders.
	 */
	public function __construct( $plugin_name, $version, $assets = null ) {

		$this->plugin_name = $plugin_name;
		$this->version     = $version;
		$this->assets      = $assets;
	}

	/**
	 * Open the shortcode wrapper div, including the configured colour theme.
	 *
	 * @since 1.0.0
	 * @return void
	 */
	private function open_wrapper() {
		// A shortcode outside the post content (archive, block theme template, page builder) is not detected in
		// advance, so the assets are enqueued here as well; WordPress prints late styles and scripts in the footer.
		if ( null !== $this->assets ) {
			$this->assets->enqueue();
		}
		$classes = 'swiss-floorball-plugin sfa-table--' . SWFL_Theme::get_table_style();
		if ( SWFL_Theme::is_table_striped() ) {
			$classes .= ' sfa-table--striped';
		}
		echo '<div class="' . esc_attr( $classes ) . '" data-sfa-theme="' . esc_attr( SWFL_Theme::get_theme() ) . '">';
	}

	/**
	 * Registers all shortcodes at once.
	 *
	 * @since  1.0.0
	 * @return void
	 */
	public function register_shortcodes() {
		foreach ( self::SHORTCODES as $tag => $callback ) {
			add_shortcode( $tag, array( $this, $callback ) );
		}
	}

	/**
	 * Render the club teams shortcode.
	 *
	 * @since    1.0.0
	 * @return   string HTML output of the shortcode.
	 */
	public function get_club_teams_func() {
		ob_start();
		$this->open_wrapper();
		SWFL_Display::render_club_teams( get_option( 'swfl_club_number' ) );
		echo '</div>';
		$output = ob_get_contents();
		ob_end_clean();
		return $output;
	}

	/**
	 * Render the club games shortcode (week by week).
	 *
	 * Attributes: season (default: current season), limit, offset, show_upcoming, show_pagination.
	 *
	 * @since    1.0.0
	 * @param    array $atts Shortcode attributes.
	 * @return   string HTML output of the shortcode.
	 */
	public function get_club_games_func( $atts ) {
		$a = shortcode_atts(
			array(
				'season'          => SWFL_Display::get_current_season(),
				'limit'           => 0,
				'offset'          => 0,
				'show_upcoming'   => 'false',
				'show_pagination' => 'false',
			),
			$this->normalize_atts( $atts )
		);

		ob_start();
		$this->open_wrapper();
		SWFL_Widgets::render_club_games( absint( get_option( 'swfl_club_number' ) ), absint( $a['season'] ), SWFL_Table_Data::get_list_options( $a ) );
		echo '</div>';
		$output = ob_get_contents();
		ob_end_clean();
		return $output;
	}

	/**
	 * Render the team games shortcode (paged around the next game).
	 *
	 * Attributes: team_id, season (default: current season), page_size (default 4), limit, offset,
	 * show_upcoming, show_pagination. Any of the last four turns the pager into a static list.
	 *
	 * @since    1.0.0
	 * @param    array $atts Shortcode attributes.
	 * @return   string HTML output of the shortcode.
	 */
	public function get_team_games_func( $atts ) {
		$a = shortcode_atts(
			array(
				'team_id'         => '',
				'season'          => SWFL_Display::get_current_season(),
				'page_size'       => 4,
				'limit'           => 0,
				'offset'          => 0,
				'show_upcoming'   => 'false',
				'show_pagination' => 'false',
			),
			$this->normalize_atts( $atts )
		);

		ob_start();
		$this->open_wrapper();
		SWFL_Widgets::render_team_games( absint( $a['team_id'] ), absint( $a['season'] ), absint( $a['page_size'] ), false, SWFL_Table_Data::get_list_options( $a ) );
		echo '</div>';
		$output = ob_get_contents();
		ob_end_clean();
		return $output;
	}

	/**
	 * Render the clubs shortcode.
	 *
	 * @since    1.0.0
	 * @return   string HTML output of the shortcode.
	 */
	public function get_clubs_func() {
		ob_start();
		$this->open_wrapper();
		SWFL_Display::render_clubs();
		echo '</div>';
		$output = ob_get_contents();
		ob_end_clean();
		return $output;
	}

	/**
	 * Render the calendars shortcode.
	 *
	 * @since    1.0.0
	 * @param    array $atts Shortcode attributes.
	 * @return   string HTML output of the shortcode.
	 */
	public function get_calendars_func( $atts ) {
		$a = shortcode_atts(
			array(
				'team_id'    => '',
				'club_id'    => '',
				'season'     => '',
				'league'     => '',
				'game_class' => '',
				'group'      => '',
			),
			$atts
		);

		ob_start();
		$this->open_wrapper();
		SWFL_Display::render_calendars(
			$a['team_id'] ? absint( $a['team_id'] ) : null,
			$a['club_id'] ? absint( $a['club_id'] ) : null,
			$a['season'] ? absint( $a['season'] ) : null,
			$a['league'] ? absint( $a['league'] ) : null,
			$a['game_class'] ? absint( $a['game_class'] ) : null,
			$a['group'] ? absint( $a['group'] ) : null
		);
		echo '</div>';
		$output = ob_get_contents();
		ob_end_clean();
		return $output;
	}

	/**
	 * Render the cups shortcode.
	 *
	 * @since    1.0.0
	 * @return   string HTML output of the shortcode.
	 */
	public function get_cups_func() {
		ob_start();
		$this->open_wrapper();
		SWFL_Display::render_cups();
		echo '</div>';
		$output = ob_get_contents();
		ob_end_clean();
		return $output;
	}

	/**
	 * Render the groups shortcode.
	 *
	 * @since    1.0.0
	 * @param    array $atts Shortcode attributes.
	 * @return   string HTML output of the shortcode.
	 */
	public function get_groups_func( $atts ) {
		$a = shortcode_atts(
			array(
				'season'     => SWFL_Display::get_current_season(),
				'league'     => '',
				'game_class' => '',
			),
			$atts
		);

		ob_start();
		$this->open_wrapper();
		SWFL_Display::render_groups( absint( $a['season'] ), absint( $a['league'] ), absint( $a['game_class'] ) );
		echo '</div>';
		$output = ob_get_contents();
		ob_end_clean();
		return $output;
	}

	/**
	 * Render the teams shortcode.
	 *
	 * @since    1.0.0
	 * @return   string HTML output of the shortcode.
	 */
	public function get_teams_func() {
		ob_start();
		$this->open_wrapper();
		SWFL_Display::render_teams();
		echo '</div>';
		$output = ob_get_contents();
		ob_end_clean();
		return $output;
	}

	/**
	 * Render the rankings shortcode.
	 *
	 * Attributes: season (default: current season), league, game_class, group (name, e.g. "Gruppe 1"), view.
	 *
	 * @since    1.0.0
	 * @param    array $atts Shortcode attributes.
	 * @return   string HTML output of the shortcode.
	 */
	public function get_rankings_func( $atts ) {
		$a = shortcode_atts(
			array(
				'season'     => SWFL_Display::get_current_season(),
				'league'     => '',
				'game_class' => '',
				'group'      => '',
				'view'       => '',
			),
			$this->normalize_atts( $atts )
		);

		ob_start();
		$this->open_wrapper();
		SWFL_Widgets::render_ranking( absint( $a['season'] ), absint( $a['league'] ), absint( $a['game_class'] ), SWFL_Request_Guard::sanitize_group( $a['group'] ), sanitize_key( $a['view'] ) );
		echo '</div>';
		$output = ob_get_contents();
		ob_end_clean();
		return $output;
	}

	/**
	 * Render the player profile shortcode.
	 *
	 * @since    1.0.0
	 * @param    array $atts Shortcode attributes.
	 * @return   string HTML output of the shortcode.
	 */
	public function get_player_func( $atts ) {
		$a = shortcode_atts(
			array(
				'player_id' => '',
			),
			$atts
		);

		ob_start();
		$this->open_wrapper();
		SWFL_Display_Stats::render_player( absint( $a['player_id'] ) );
		echo '</div>';
		$output = ob_get_contents();
		ob_end_clean();
		return $output;
	}

	/**
	 * Render the national players shortcode.
	 *
	 * @since    1.0.0
	 * @return   string HTML output of the shortcode.
	 */
	public function get_national_players_func() {
		ob_start();
		$this->open_wrapper();
		SWFL_Display_Stats::render_national_players();
		echo '</div>';
		$output = ob_get_contents();
		ob_end_clean();
		return $output;
	}

	/**
	 * Render the topscorers shortcode.
	 *
	 * Attributes: season (default: current season), league, game_class, limit, offset, show_pagination.
	 *
	 * @since    1.0.0
	 * @param    array $atts Shortcode attributes.
	 * @return   string HTML output of the shortcode.
	 */
	public function get_topscorers_func( $atts ) {
		$a = shortcode_atts(
			array(
				'season'          => SWFL_Display::get_current_season(),
				'league'          => '',
				'game_class'      => '',
				'group'           => '',
				'limit'           => 0,
				'offset'          => 0,
				'show_upcoming'   => 'false',
				'show_pagination' => 'false',
			),
			$atts
		);

		ob_start();
		$this->open_wrapper();
		SWFL_Display_Stats::render_topscorers( absint( $a['season'] ), absint( $a['league'] ), absint( $a['game_class'] ), SWFL_Table_Data::get_list_options( $a ) );
		echo '</div>';
		$output = ob_get_contents();
		ob_end_clean();
		return $output;
	}

	/**
	 * Render the game events shortcode.
	 *
	 * @since    1.0.0
	 * @param    array $atts Shortcode attributes.
	 * @return   string HTML output of the shortcode.
	 */
	public function get_game_events_func( $atts ) {
		$a = shortcode_atts(
			array(
				'game_id' => '',
			),
			$atts
		);

		ob_start();
		$this->open_wrapper();
		SWFL_Display_Stats::render_game_events( absint( $a['game_id'] ) );
		echo '</div>';
		$output = ob_get_contents();
		ob_end_clean();
		return $output;
	}

	/**
	 * Allow hyphenated attribute names as used by the official web components (game-class, club-id).
	 *
	 * @since 1.1.0
	 * @param array|string $atts Raw shortcode attributes.
	 * @return array Attributes with hyphens in the names replaced by underscores.
	 */
	private function normalize_atts( $atts ) {
		$normalized = array();
		foreach ( (array) $atts as $name => $value ) {
			$normalized[ str_replace( '-', '_', (string) $name ) ] = $value;
		}
		return $normalized;
	}

	/**
	 * Render the league games shortcode.
	 *
	 * Attributes: game_class, league, season (default: current season), group (name, e.g. "Gruppe 1").
	 *
	 * @since 1.1.0
	 * @param array $atts Shortcode attributes.
	 * @return string HTML output of the shortcode.
	 */
	public function get_league_games_func( $atts ) {
		$a = shortcode_atts(
			array(
				'game_class' => '',
				'league'     => '',
				'season'     => SWFL_Display::get_current_season(),
				'group'      => '',
			),
			$this->normalize_atts( $atts )
		);

		ob_start();
		$this->open_wrapper();
		SWFL_Widgets::render_league_games( absint( $a['game_class'] ), absint( $a['league'] ), absint( $a['season'] ), SWFL_Request_Guard::sanitize_group( $a['group'] ) );
		echo '</div>';
		$output = ob_get_contents();
		ob_end_clean();
		return $output;
	}

	/**
	 * Render the club team games shortcode (team selector plus paged games).
	 *
	 * Attributes: season (default: current season), page_size (default 4).
	 *
	 * @since 1.1.0
	 * @param array $atts Shortcode attributes.
	 * @return string HTML output of the shortcode.
	 */
	public function get_club_team_games_func( $atts ) {
		$a = shortcode_atts(
			array(
				'season'    => SWFL_Display::get_current_season(),
				'page_size' => 4,
			),
			$this->normalize_atts( $atts )
		);

		ob_start();
		$this->open_wrapper();
		SWFL_Widgets::render_club_team_games( absint( get_option( 'swfl_club_number' ) ), absint( $a['season'] ), absint( $a['page_size'] ) );
		echo '</div>';
		$output = ob_get_contents();
		ob_end_clean();
		return $output;
	}

	/**
	 * Render the Mobiliar topscorer shortcode.
	 *
	 * Attributes: club_id (optional; without it the topscorers of the whole league are shown), season (default: current season).
	 *
	 * @since 1.1.0
	 * @param array $atts Shortcode attributes.
	 * @return string HTML output of the shortcode.
	 */
	public function get_mobiliar_topscorer_func( $atts ) {
		$a = shortcode_atts(
			array(
				'club_id' => '',
				'season'  => SWFL_Display::get_current_season(),
			),
			$this->normalize_atts( $atts )
		);

		ob_start();
		$this->open_wrapper();
		SWFL_Widgets::render_mobiliar_topscorers( absint( $a['club_id'] ), absint( $a['season'] ) );
		echo '</div>';
		$output = ob_get_contents();
		ob_end_clean();
		return $output;
	}

	/**
	 * Render the next game shortcode.
	 *
	 * Attributes: team_id (default: the club of the settings), season (default: current season),
	 * limit (default 1, at most 10).
	 *
	 * @since  2.0.4
	 * @param  array $atts Shortcode attributes.
	 * @return string HTML output of the shortcode.
	 */
	public function get_next_game_func( $atts ) {
		return $this->render_highlight( $atts, array( 'SWFL_Highlights', 'render_next_game' ) );
	}

	/**
	 * Render the latest result shortcode.
	 *
	 * Attributes: team_id (default: the club of the settings), season (default: current season),
	 * limit (default 1, at most 10).
	 *
	 * @since  2.0.4
	 * @param  array $atts Shortcode attributes.
	 * @return string HTML output of the shortcode.
	 */
	public function get_last_result_func( $atts ) {
		return $this->render_highlight( $atts, array( 'SWFL_Highlights', 'render_last_result' ) );
	}

	/**
	 * Shared output of the next game and latest result shortcodes.
	 *
	 * @since  2.0.4
	 * @param  array    $atts     Shortcode attributes.
	 * @param  callable $renderer SWFL_Highlights render method.
	 * @return string HTML output of the shortcode.
	 */
	private function render_highlight( $atts, $renderer ) {
		$a = shortcode_atts(
			array(
				'team_id' => '',
				'season'  => SWFL_Display::get_current_season(),
				'limit'   => 1,
			),
			$this->normalize_atts( $atts )
		);

		ob_start();
		$this->open_wrapper();
		call_user_func( $renderer, absint( get_option( 'swfl_club_number' ) ), absint( $a['season'] ), absint( $a['team_id'] ), absint( $a['limit'] ) );
		echo '</div>';
		$output = ob_get_contents();
		ob_end_clean();
		return $output;
	}
}
