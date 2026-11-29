<?php
/**
 * Tests of the column roles and the score split used by the table styles.
 *
 * @package SWFL
 */

// Loaded by run.php after bootstrap.php, which defines ABSPATH on the command line only.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

swfl_test(
	'table data: the columns of games and rankings get their role from the API labels',
	function () {
		swfl_same(
			array(
				0 => 'sfa-col-date',
				1 => 'sfa-col-place',
				2 => 'sfa-col-home',
				3 => 'sfa-col-logo',
				4 => 'sfa-col-vs',
				5 => 'sfa-col-logo',
				6 => 'sfa-col-away',
				7 => 'sfa-col-score',
			),
			SWFL_Table_Data::get_column_roles( array( 'Datum / Zeit', 'Ort', 'Heimteam', '', '-', '', 'Gastteam', 'Resultat', '📺' ) ),
			'league games'
		);
		swfl_same(
			array(
				0  => 'sfa-col-rank',
				1  => 'sfa-col-logo',
				2  => 'sfa-col-team',
				3  => 'sfa-col-num',
				4  => 'sfa-col-num',
				5  => 'sfa-col-num',
				6  => 'sfa-col-num',
				7  => 'sfa-col-num',
				8  => 'sfa-col-num',
				9  => 'sfa-col-num',
				10 => 'sfa-col-num',
				11 => 'sfa-col-points',
			),
			SWFL_Table_Data::get_column_roles( array( 'Rg.', '', 'Team', 'Sp', 'SoW', 'S', 'U', 'N', 'T', 'TD', 'PQ', 'P' ) ),
			'ranking'
		);
		swfl_same( array(), SWFL_Table_Data::get_column_roles( array( 'Club name', 'Club ID' ) ), 'unknown labels get no role' );
	}
);

swfl_test(
	'table data: a result splits into the score and the period scores',
	function () {
		swfl_same(
			array(
				'score'  => '6:2',
				'detail' => '(3:2, 3:0, 0:0)',
			),
			SWFL_Table_Data::split_score( '6:2 (3:2, 3:0, 0:0)' )
		);
		swfl_same(
			array(
				'score'  => '10:9',
				'detail' => 'n.V.',
			),
			SWFL_Table_Data::split_score( ' 10 : 9 n.V.' )
		);
		swfl_same(
			array(
				'score'  => '4:3',
				'detail' => '',
			),
			SWFL_Table_Data::split_score( '4:3' )
		);
		swfl_same( null, SWFL_Table_Data::split_score( '-:-' ), 'no score yet' );
		swfl_same( null, SWFL_Table_Data::split_score( '' ) );
		swfl_same( null, SWFL_Table_Data::split_score( 'verschoben' ) );
	}
);
