<?php

use PHPUnit\Framework\TestCase;

class TestTopTrackedSecurity extends TestCase {

	public static $object_wakeup_called = false;

	protected function setUp(): void {
		parent::setUp();
		$GLOBALS['wfp_security_test_posts'] = array();
		$GLOBALS['wfp_security_test_meta']  = array();
		self::$object_wakeup_called        = false;
	}

	public function test_serialized_object_string_is_not_unserialized_again(): void {
		$source_post_id = $this->add_post( 'publish' );
		$payload        = serialize( new WFP_Test_Untrusted_Object() );
		$this->add_meta( $source_post_id, $payload );

		\WebberZone\WFP\Top_Tracked::get_posts( 10 );

		$this->assertFalse( self::$object_wakeup_called );
	}

	public function test_pending_posts_are_not_counted_as_sources(): void {
		$destination_post_id = $this->add_post( 'publish' );
		$source_post_id      = $this->add_post( 'pending' );
		$this->add_meta( $source_post_id, array( $destination_post_id ) );

		$this->assertSame( array(), \WebberZone\WFP\Top_Tracked::get_posts( 10 ) );
	}

	public function test_array_metadata_still_ranks_tracked_posts(): void {
		$destination_post_id = $this->add_post( 'publish' );
		$source_post_id      = $this->add_post( 'publish' );
		$this->add_meta( $source_post_id, array( (string) $destination_post_id, $destination_post_id, array( 'invalid' ), 'not-an-id', 0 ) );

		$this->assertSame(
			array(
				array(
					'post_id' => $destination_post_id,
					'count'   => 1,
				),
			),
			\WebberZone\WFP\Top_Tracked::get_posts( 10 )
		);
	}

	private function add_post( string $status ): int {
		$post_id = count( $GLOBALS['wfp_security_test_posts'] ) + 1;
		$post    = new WP_Post();
		$post->post_status = $status;
		$GLOBALS['wfp_security_test_posts'][ $post_id ] = $post;

		return $post_id;
	}

	private function add_meta( int $post_id, $value ): void {
		$GLOBALS['wfp_security_test_meta'][ $post_id ]['wheredidtheycomefrom'] = $value;
	}
}

class WFP_Test_Untrusted_Object {

	public function __wakeup(): void {
		TestTopTrackedSecurity::$object_wakeup_called = true;
	}
}
