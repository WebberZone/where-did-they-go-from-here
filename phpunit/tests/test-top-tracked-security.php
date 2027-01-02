<?php

/**
 * Tests for Top Tracked metadata handling.
 */
class Test_Top_Tracked_Security_Integration extends WP_UnitTestCase {

	public function test_serialized_object_string_is_not_unserialized_again(): void {
		$source_post_id = self::factory()->post->create( array( 'post_status' => 'publish' ) );
		$payload        = serialize( new WFP_Integration_Test_Untrusted_Object() );
		add_post_meta( $source_post_id, 'wheredidtheycomefrom', $payload );

		WFP_Integration_Test_Untrusted_Object::$wakeup_called = false;

		\WebberZone\WFP\Top_Tracked::get_posts( 10 );

		$this->assertFalse( WFP_Integration_Test_Untrusted_Object::$wakeup_called );
	}

	public function test_pending_posts_are_not_counted_as_sources(): void {
		$destination_post_id = self::factory()->post->create();
		$source_post_id      = self::factory()->post->create( array( 'post_status' => 'pending' ) );
		add_post_meta( $source_post_id, 'wheredidtheycomefrom', array( $destination_post_id ) );

		$this->assertSame( array(), \WebberZone\WFP\Top_Tracked::get_posts( 10 ) );
	}

	public function test_array_metadata_still_ranks_tracked_posts(): void {
		$destination_post_id = self::factory()->post->create();
		$source_post_id      = self::factory()->post->create();
		add_post_meta( $source_post_id, 'wheredidtheycomefrom', array( (string) $destination_post_id, (string) $destination_post_id, array( 'invalid' ), 'not-an-id', 0 ) );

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
}

class WFP_Integration_Test_Untrusted_Object {

	public static $wakeup_called = false;

	public function __wakeup(): void {
		self::$wakeup_called = true;
	}
}
