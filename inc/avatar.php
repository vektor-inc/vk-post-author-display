<?php
/**
 * Use the profile picture set by this plugin as the WordPress avatar.
 * このプラグインで設定したプロフィール写真を、WordPress のアバターとして使う。
 *
 * @package vk-post-author-display
 */

/**
 * Get the user an avatar is requested for.
 * アバターの取得対象から、該当するユーザーを取得する。
 *
 * @param mixed $id_or_email User ID, email address, WP_User, WP_Post or WP_Comment. / ユーザー ID・メールアドレス・WP_User・WP_Post・WP_Comment。
 * @return WP_User|false The user, or false when there is none. / ユーザー。該当しない場合は false。
 */
function pad_get_avatar_user( $id_or_email ) {
	if ( $id_or_email instanceof WP_User ) {
		return $id_or_email;
	}

	if ( $id_or_email instanceof WP_Post ) {
		return get_user_by( 'id', (int) $id_or_email->post_author );
	}

	if ( is_object( $id_or_email ) && isset( $id_or_email->comment_ID ) ) {
		$comment = get_comment( $id_or_email );
		// Do not look up the user by the comment email: anyone can type it, so it would allow impersonation and reveal registered emails.
		// コメントのメールアドレスからはユーザーを探さない。誰でも入力できるため、なりすましや登録済みアドレスの特定につながる。
		if ( ! $comment || empty( $comment->user_id ) || ! is_avatar_comment_type( get_comment_type( $comment ) ) ) {
			return false;
		}
		return get_user_by( 'id', (int) $comment->user_id );
	}

	if ( is_numeric( $id_or_email ) ) {
		return get_user_by( 'id', absint( $id_or_email ) );
	}

	if ( is_string( $id_or_email ) && is_email( $id_or_email ) ) {
		return get_user_by( 'email', $id_or_email );
	}

	return false;
}

/**
 * Get the URL of the square image best suited to the given display size.
 * 表示サイズに合う、正方形の画像の URL を取得する。
 *
 * @param int $attachment_id Attachment ID. / 画像の ID。
 * @param int $size          Display size in pixels. / 表示サイズ（px）。
 * @return string Image URL, or an empty string when the image does not exist. / 画像の URL。画像が無い場合は空文字。
 */
function pad_get_square_image_url( $attachment_id, $size ) {
	$metadata   = wp_get_attachment_metadata( $attachment_id );
	$candidates = array();

	// Collect only square images: avatars are output with the same width and height, so other ratios would be distorted.
	// 正方形の画像だけを集める。アバターは縦横同じ大きさで出力されるため、ほかの比率ではゆがむ。
	if ( ! empty( $metadata['sizes'] ) && is_array( $metadata['sizes'] ) ) {
		foreach ( $metadata['sizes'] as $size_name => $size_data ) {
			if ( ! empty( $size_data['width'] ) && ! empty( $size_data['height'] ) && (int) $size_data['width'] === (int) $size_data['height'] ) {
				$candidates[ $size_name ] = (int) $size_data['width'];
			}
		}
	}
	if ( ! empty( $metadata['width'] ) && ! empty( $metadata['height'] ) && (int) $metadata['width'] === (int) $metadata['height'] ) {
		$candidates['full'] = (int) $metadata['width'];
	}

	// Choose the smallest image that covers the display size, or the largest one when none does.
	// 表示サイズを満たす最小の画像を選ぶ。無ければ、いちばん大きい画像を選ぶ。
	asort( $candidates );
	$image_size = 'thumbnail';
	foreach ( $candidates as $size_name => $width ) {
		$image_size = $size_name;
		if ( $width >= $size ) {
			break;
		}
	}

	$image = wp_get_attachment_image_src( $attachment_id, $image_size );
	return $image ? $image[0] : '';
}

/**
 * Add object-fit: cover to the extra attributes of the avatar img tag.
 * アバターの img タグの追加属性に、object-fit: cover を加える。
 *
 * @param string $extra_attr Extra attributes. / 追加属性。
 * @return string Extra attributes with the style added. / スタイルを加えた追加属性。
 */
function pad_add_avatar_object_fit( $extra_attr ) {
	// Merge into the existing style attribute (e.g. the border of the Avatar block): a second style attribute would be ignored.
	// 既存の style 属性（アバターブロックの枠線など）にまとめる。style 属性を2つ書くと、後ろが無視されるため。
	// Skip quoted values first, so that "style=" inside another attribute (e.g. title) is not changed.
	// 引用符で囲まれた値は先に読み飛ばし、ほかの属性（title など）の値に含まれる「style=」を書き換えないようにする。
	$pattern = '/(?:"[^"]*"|\'[^\']*\')(*SKIP)(*FAIL)|(?<!\S)style=["\']/';
	$merged  = preg_replace( $pattern, '$0object-fit:cover;', $extra_attr, 1, $count );
	return $count ? $merged : trim( $extra_attr . ' style="object-fit:cover;"' );
}

/**
 * Replace the avatar with the profile picture when the setting is on.
 * 設定が ON のとき、アバターをプロフィール写真に差し替える。
 *
 * @param array $args        Avatar arguments. / アバターの引数。
 * @param mixed $id_or_email The avatar to retrieve. / アバターの取得対象。
 * @return array Avatar arguments. / アバターの引数。
 */
function pad_replace_avatar_with_profile_image( $args, $id_or_email ) {
	// Leave the avatar when another plugin has already set it, or when the default avatar is requested (Discussion settings).
	// ほかのプラグインが設定済みのときと、既定のアバターを求められたとき（ディスカッション設定の見本）は差し替えない。
	if ( isset( $args['url'] ) || ! empty( $args['force_default'] ) ) {
		return $args;
	}

	$options = pad_get_plugin_options();
	if ( 'yes' !== $options['use_profile_image_as_avatar'] ) {
		return $args;
	}

	$user = pad_get_avatar_user( $id_or_email );
	if ( ! $user ) {
		return $args;
	}

	$attachment_id = absint( get_user_meta( $user->ID, 'user_profile_image', true ) );
	if ( ! $attachment_id ) {
		return $args;
	}

	// Keep the normal avatar when the image has been deleted from the media library.
	// 画像がメディアライブラリから削除されている場合は、通常のアバターのままにする。
	$url = pad_get_square_image_url( $attachment_id, (int) $args['size'] );
	if ( '' === $url ) {
		return $args;
	}

	$args['url']          = $url;
	$args['found_avatar'] = true;
	// A small image without a square version is used as is, so crop it on display instead of stretching it.
	// 正方形の縮小版が無い小さな画像は元画像のまま使うため、引き伸ばさずに表示側で切り抜く。
	$args['extra_attr'] = pad_add_avatar_object_fit( isset( $args['extra_attr'] ) ? $args['extra_attr'] : '' );
	return $args;
}
add_filter( 'pre_get_avatar_data', 'pad_replace_avatar_with_profile_image', 10, 2 );
