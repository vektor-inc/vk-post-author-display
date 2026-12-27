<?php
/**
 * Class AvatarTest
 *
 * @package vk-post-author-display
 */

class AvatarTest extends WP_UnitTestCase {

	/**
	 * Create an attachment with the given metadata (no real file is needed to build the URL).
	 * 指定したメタデータを持つ画像を登録する（URL の組み立てに実ファイルは不要）。
	 *
	 * @param int   $width  Full image width. / 元画像の幅。
	 * @param int   $height Full image height. / 元画像の高さ。
	 * @param array $sizes  Size name => array( width, height ). / サイズ名 => array( 幅, 高さ )。
	 * @return int Attachment ID. / 画像の ID。
	 */
	private function create_image( $width, $height, $sizes ) {
		$attachment_id = self::factory()->attachment->create_object(
			'photo.jpg',
			0,
			array(
				'post_mime_type' => 'image/jpeg',
				'post_type'      => 'attachment',
			)
		);
		$metadata      = array(
			'width'  => $width,
			'height' => $height,
			'file'   => 'photo.jpg',
			'sizes'  => array(),
		);
		foreach ( $sizes as $name => $size ) {
			$metadata['sizes'][ $name ] = array(
				'file'      => 'photo-' . $name . '.jpg',
				'width'     => $size[0],
				'height'    => $size[1],
				'mime-type' => 'image/jpeg',
			);
		}
		wp_update_attachment_metadata( $attachment_id, $metadata );
		return $attachment_id;
	}

	/**
	 * Test pad_get_avatar_user().
	 * pad_get_avatar_user() のテスト。
	 *
	 * @return void
	 */
	public function test_pad_get_avatar_user() {
		$user_id = self::factory()->user->create( array( 'user_email' => 'author@example.com' ) );
		$post    = self::factory()->post->create_and_get( array( 'post_author' => $user_id ) );
		$comment = array(
			'comment_post_ID'      => $post->ID,
			'comment_author_email' => 'author@example.com',
		);

		$test_cases = array(
			array(
				'test_condition_name' => 'ユーザー ID => そのユーザー',
				'id_or_email'         => $user_id,
				'expected'            => $user_id,
			),
			array(
				'test_condition_name' => '登録済みのメールアドレス => そのユーザー',
				'id_or_email'         => 'author@example.com',
				'expected'            => $user_id,
			),
			array(
				'test_condition_name' => 'WP_User => そのユーザー',
				'id_or_email'         => get_user_by( 'id', $user_id ),
				'expected'            => $user_id,
			),
			array(
				'test_condition_name' => 'WP_Post => 投稿者',
				'id_or_email'         => $post,
				'expected'            => $user_id,
			),
			array(
				'test_condition_name' => 'ログインユーザーのコメント => そのユーザー',
				'id_or_email'         => self::factory()->comment->create_and_get( array_merge( $comment, array( 'user_id' => $user_id ) ) ),
				'expected'            => $user_id,
			),
			array(
				'test_condition_name' => '未ログインで登録者のメールアドレスを入力したコメント => 該当なし（なりすまし防止）',
				'id_or_email'         => self::factory()->comment->create_and_get( $comment ),
				'expected'            => 0,
			),
			array(
				'test_condition_name' => 'ピンバック => 該当なし',
				'id_or_email'         => self::factory()->comment->create_and_get(
					array_merge(
						$comment,
						array(
							'user_id'      => $user_id,
							'comment_type' => 'pingback',
						)
					)
				),
				'expected'            => 0,
			),
			array(
				'test_condition_name' => '存在しないユーザー ID => 該当なし',
				'id_or_email'         => 999999,
				'expected'            => 0,
			),
			array(
				'test_condition_name' => 'null => 該当なし',
				'id_or_email'         => null,
				'expected'            => 0,
			),
		);

		foreach ( $test_cases as $case ) {
			$user   = pad_get_avatar_user( $case['id_or_email'] );
			$actual = $user ? $user->ID : 0;
			$this->assertSame( $case['expected'], $actual, $case['test_condition_name'] );
		}
	}

	/**
	 * Test pad_get_square_image_url().
	 * pad_get_square_image_url() のテスト。
	 *
	 * @return void
	 */
	public function test_pad_get_square_image_url() {
		$landscape = $this->create_image(
			1200,
			800,
			array(
				'medium'    => array( 300, 200 ),
				'thumbnail' => array( 150, 150 ),
			)
		);
		$square    = $this->create_image(
			1000,
			1000,
			array(
				'medium'    => array( 300, 300 ),
				'thumbnail' => array( 150, 150 ),
			)
		);
		$no_sizes  = $this->create_image( 120, 80, array() );

		$test_cases = array(
			array(
				'test_condition_name' => '正方形の画像を 96px で表示 => 足りる中で最小の thumbnail',
				'attachment_id'       => $square,
				'size'                => 96,
				'expected'            => 'photo-thumbnail.jpg',
			),
			array(
				'test_condition_name' => '正方形の画像を 192px で表示 => medium',
				'attachment_id'       => $square,
				'size'                => 192,
				'expected'            => 'photo-medium.jpg',
			),
			array(
				'test_condition_name' => '正方形の画像を 500px で表示 => 元画像',
				'attachment_id'       => $square,
				'size'                => 500,
				'expected'            => 'photo.jpg',
			),
			array(
				'test_condition_name' => '横長の画像を 192px で表示 => ゆがまないよう正方形の thumbnail',
				'attachment_id'       => $landscape,
				'size'                => 192,
				'expected'            => 'photo-thumbnail.jpg',
			),
			array(
				'test_condition_name' => '縮小版が無い小さな横長画像 => 元画像',
				'attachment_id'       => $no_sizes,
				'size'                => 96,
				'expected'            => 'photo.jpg',
			),
			array(
				'test_condition_name' => '存在しない画像 => 空文字',
				'attachment_id'       => 999999,
				'size'                => 96,
				'expected'            => '',
			),
		);

		foreach ( $test_cases as $case ) {
			$actual = pad_get_square_image_url( $case['attachment_id'], $case['size'] );
			$this->assertSame( $case['expected'], wp_basename( $actual ), $case['test_condition_name'] );
		}
	}

	/**
	 * Test pad_add_avatar_object_fit().
	 * pad_add_avatar_object_fit() のテスト。
	 *
	 * @return void
	 */
	public function test_pad_add_avatar_object_fit() {
		$test_cases = array(
			array(
				'test_condition_name' => '追加属性なし => style を追加',
				'extra_attr'          => '',
				'expected'            => 'style="object-fit:cover;"',
			),
			array(
				'test_condition_name' => 'style 以外の属性あり => 残したまま style を追加',
				'extra_attr'          => 'data-style="a"',
				'expected'            => 'data-style="a" style="object-fit:cover;"',
			),
			array(
				'test_condition_name' => 'style あり（アバターブロックの枠線） => 1つの style にまとめる',
				'extra_attr'          => ' style="border-radius:8px;"',
				'expected'            => ' style="object-fit:cover;border-radius:8px;"',
			),
			array(
				'test_condition_name' => 'シングルクォートの style あり => 1つの style にまとめる',
				'extra_attr'          => "style='border-radius:8px;'",
				'expected'            => "style='object-fit:cover;border-radius:8px;'",
			),
			array(
				'test_condition_name' => 'ほかの属性の値に style= が含まれる => その値は変えずに style を追加',
				'extra_attr'          => "title='例: style=\"rounded\"'",
				'expected'            => "title='例: style=\"rounded\"' style=\"object-fit:cover;\"",
			),
			array(
				'test_condition_name' => 'ほかの属性の値に style= が含まれ、style もあり => 実際の style だけにまとめる',
				'extra_attr'          => "title='例: style=\"rounded\"' style=\"border-radius:8px;\"",
				'expected'            => "title='例: style=\"rounded\"' style=\"object-fit:cover;border-radius:8px;\"",
			),
		);

		foreach ( $test_cases as $case ) {
			$this->assertSame( $case['expected'], pad_add_avatar_object_fit( $case['extra_attr'] ), $case['test_condition_name'] );
		}
	}

	/**
	 * Test pad_replace_avatar_with_profile_image() through get_avatar_data().
	 * get_avatar_data() を通して pad_replace_avatar_with_profile_image() をテストする。
	 *
	 * @return void
	 */
	public function test_pad_replace_avatar_with_profile_image() {
		$image_id = $this->create_image( 1000, 1000, array( 'thumbnail' => array( 150, 150 ) ) );

		$test_cases = array(
			array(
				'test_condition_name' => '設定が未保存（初期値） => 通常のアバター',
				'option'              => null,
				'image_id'            => $image_id,
				'args'                => array(),
				'expected'            => false,
			),
			array(
				'test_condition_name' => '設定が no => 通常のアバター',
				'option'              => 'no',
				'image_id'            => $image_id,
				'args'                => array(),
				'expected'            => false,
			),
			array(
				'test_condition_name' => '設定が yes で写真あり => プロフィール写真',
				'option'              => 'yes',
				'image_id'            => $image_id,
				'args'                => array(),
				'expected'            => true,
			),
			array(
				'test_condition_name' => '設定が yes で写真なし => 通常のアバター',
				'option'              => 'yes',
				'image_id'            => '',
				'args'                => array(),
				'expected'            => false,
			),
			array(
				'test_condition_name' => '設定が yes で写真が削除済み => 通常のアバター',
				'option'              => 'yes',
				'image_id'            => 999999,
				'args'                => array(),
				'expected'            => false,
			),
			array(
				'test_condition_name' => '設定が yes で既定のアバターを要求 => 通常のアバター',
				'option'              => 'yes',
				'image_id'            => $image_id,
				'args'                => array( 'force_default' => true ),
				'expected'            => false,
			),
		);

		foreach ( $test_cases as $case ) {
			delete_option( 'pad_plugin_options' );
			if ( null !== $case['option'] ) {
				update_option( 'pad_plugin_options', array( 'use_profile_image_as_avatar' => $case['option'] ) );
			}
			$user_id = self::factory()->user->create();
			update_user_meta( $user_id, 'user_profile_image', $case['image_id'] );

			$data   = get_avatar_data( $user_id, $case['args'] );
			$actual = 'photo-thumbnail.jpg' === wp_basename( $data['url'] );
			$this->assertSame( $case['expected'], $actual, $case['test_condition_name'] );
			$this->assertTrue( $data['found_avatar'], $case['test_condition_name'] );

			// The style that prevents distortion is output only when the avatar is replaced.
			// ゆがみを防ぐ style は、差し替えたときだけ出力される。
			$html = get_avatar( $user_id, 96, '', '', $case['args'] );
			$this->assertSame( $case['expected'], false !== strpos( $html, 'object-fit:cover;' ), $case['test_condition_name'] );
		}
		delete_option( 'pad_plugin_options' );
	}

	/**
	 * Test how pad_plugin_options_validate() saves the avatar setting.
	 * pad_plugin_options_validate() がアバターの設定をどう保存するかのテスト。
	 *
	 * @return void
	 */
	public function test_pad_plugin_options_validate() {
		$test_cases = array(
			array(
				'test_condition_name' => 'yes => yes',
				'input'               => array( 'use_profile_image_as_avatar' => 'yes' ),
				'expected'            => 'yes',
			),
			array(
				'test_condition_name' => 'no => no',
				'input'               => array( 'use_profile_image_as_avatar' => 'no' ),
				'expected'            => 'no',
			),
			array(
				'test_condition_name' => '想定外の値 => no',
				'input'               => array( 'use_profile_image_as_avatar' => '<script>' ),
				'expected'            => 'no',
			),
			array(
				'test_condition_name' => '値が送られていない => no',
				'input'               => array(),
				'expected'            => 'no',
			),
		);

		foreach ( $test_cases as $case ) {
			$output = pad_plugin_options_validate( array_merge( pad_get_default_options(), array( 'use_profile_image_as_avatar' => null ), $case['input'] ) );
			$this->assertSame( $case['expected'], $output['use_profile_image_as_avatar'], $case['test_condition_name'] );
		}
	}
}
