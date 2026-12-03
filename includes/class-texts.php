<?php
/**
 * Visitor-facing copy.
 *
 * @package CorrectCookieConsent
 */

namespace CorrectCookieConsent;

defined( 'ABSPATH' ) || exit;

/**
 * Every visitor string, in one place. English strings are the gettext source; Swedish lives in the .po file.
 */
class Texts {

	/**
	 * Banner and preferences strings.
	 *
	 * @return array<string, string>
	 */
	public static function banner(): array {
		return array(
			'title'           => __( 'We use cookies', 'correct-cookie-consent' ),
			'policy_link'     => __( 'Read our cookie policy', 'correct-cookie-consent' ),
			'accept_all'      => __( 'Accept all', 'correct-cookie-consent' ),
			'reject_all'      => __( 'Reject all', 'correct-cookie-consent' ),
			'customize'       => __( 'Customise', 'correct-cookie-consent' ),
			'save'            => __( 'Accept selected', 'correct-cookie-consent' ),
			'ok'              => __( 'OK', 'correct-cookie-consent' ),
			'details'         => __( 'Show details', 'correct-cookie-consent' ),
			'not_used'        => __( 'Not used', 'correct-cookie-consent' ),
			'not_used_note'   => __( 'This website does not use these cookies right now. If that changes, we will ask you again.', 'correct-cookie-consent' ),
			'close'           => __( 'Close', 'correct-cookie-consent' ),
			'settings_button' => __( 'Cookie settings', 'correct-cookie-consent' ),
			'always_on'       => __( 'Always on', 'correct-cookie-consent' ),
			'modal_title'     => __( 'Cookie settings', 'correct-cookie-consent' ),
			'modal_intro'     => __( 'Choose which types of cookies you accept. Necessary cookies cannot be switched off because the website does not work without them.', 'correct-cookie-consent' ),
		);
	}

	/**
	 * The banner sentence: names the optional types in use, or says only necessary cookies are used.
	 *
	 * @param string[] $optional Optional categories in use, canonical order.
	 * @return string
	 */
	public static function banner_text( array $optional ): string {
		$names = array();
		foreach ( array( 'preferences', 'statistics', 'marketing' ) as $cat ) {
			if ( in_array( $cat, $optional, true ) ) {
				$names[] = self::category_in_sentence( $cat );
			}
		}
		if ( ! $names ) {
			return __( 'We only use necessary cookies, which the website needs to work. They do not need your consent, but you can see which they are.', 'correct-cookie-consent' );
		}
		$last = array_pop( $names );
		/* translators: 1: comma-separated cookie types, 2: the last type. */
		$list = $names ? sprintf( __( '%1$s and %2$s', 'correct-cookie-consent' ), implode( ', ', $names ), $last ) : $last;
		/* translators: %s: cookie types in use, e.g. "statistics and marketing". */
		return sprintf( __( 'We use necessary cookies to make this website work. With your consent, we also use cookies for %s. You can change or withdraw your consent at any time.', 'correct-cookie-consent' ), $list );
	}

	/**
	 * Modal intro.
	 *
	 * @param bool $optional_used Whether any optional category is in use.
	 * @return string
	 */
	public static function modal_intro( bool $optional_used ): string {
		if ( $optional_used ) {
			return self::banner()['modal_intro'];
		}
		return __( 'This website only uses necessary cookies right now. The other types are listed so you can see what is not used.', 'correct-cookie-consent' );
	}

	/**
	 * Disclosure label for a category's items.
	 *
	 * @param int $n Number of items.
	 * @return string
	 */
	public static function show_items( int $n ): string {
		/* translators: %d: number of cookies, storage items and external services in a category. */
		return sprintf( __( 'Show which (%d)', 'correct-cookie-consent' ), $n );
	}

	/**
	 * Category name.
	 *
	 * @param string $cat Category key.
	 * @return string
	 */
	public static function category_label( string $cat ): string {
		switch ( $cat ) {
			case 'necessary':
				return __( 'Necessary', 'correct-cookie-consent' );
			case 'preferences':
				return __( 'Preferences', 'correct-cookie-consent' );
			case 'statistics':
				return __( 'Statistics', 'correct-cookie-consent' );
			case 'marketing':
				return __( 'Marketing', 'correct-cookie-consent' );
			default:
				return __( 'Unclassified', 'correct-cookie-consent' );
		}
	}

	/**
	 * Category description for the preferences modal.
	 *
	 * @param string $cat Category key.
	 * @return string
	 */
	public static function category_description( string $cat ): string {
		switch ( $cat ) {
			case 'necessary':
				return __( 'Required for basic functions such as security and remembering your cookie choice.', 'correct-cookie-consent' );
			case 'preferences':
				return __( 'Remember your choices, such as language.', 'correct-cookie-consent' );
			case 'statistics':
				return __( 'Help us understand how the website is used, through anonymised statistics.', 'correct-cookie-consent' );
			case 'marketing':
				return __( 'Used to show relevant ads and embedded content such as YouTube.', 'correct-cookie-consent' );
			default:
				return __( 'Cookies that have not yet been classified.', 'correct-cookie-consent' );
		}
	}

	/**
	 * "N cookies".
	 *
	 * @param int $n Count.
	 * @return string
	 */
	public static function category_count( int $n ): string {
		/* translators: %d: number of cookies, storage items and external services in a category. */
		return sprintf( _n( '%d item', '%d items', $n, 'correct-cookie-consent' ), $n );
	}

	/**
	 * Short label shown after a declaration entry that is not a cookie.
	 *
	 * @param string $type cookie, storage or domain.
	 * @return string Empty for cookies.
	 */
	public static function type_label( string $type ): string {
		if ( 'storage' === $type ) {
			return __( 'Storage', 'correct-cookie-consent' );
		}
		if ( 'domain' === $type ) {
			return __( 'External service', 'correct-cookie-consent' );
		}
		return '';
	}

	/**
	 * Category as used inside a sentence ("cookies for marketing").
	 *
	 * @param string $cat Category key.
	 * @return string
	 */
	private static function category_in_sentence( string $cat ): string {
		switch ( $cat ) {
			case 'preferences':
				return _x( 'preferences', 'category in a sentence', 'correct-cookie-consent' );
			case 'statistics':
				return _x( 'statistics', 'category in a sentence', 'correct-cookie-consent' );
			default:
				// Blocked content is never necessary; anything else is treated as marketing.
				return _x( 'marketing', 'category in a sentence', 'correct-cookie-consent' );
		}
	}

	/**
	 * Blocked-embed placeholder copy.
	 *
	 * @param string $label    Service name, e.g. YouTube.
	 * @param string $category Category key.
	 * @return array{text:string, accept:string, open:string}
	 */
	public static function placeholder( string $label, string $category ): array {
		$cat = self::category_in_sentence( $category );
		return array(
			/* translators: 1: service name, 2: category in a sentence, e.g. marketing. */
			'text'   => sprintf( __( 'This content comes from %1$s, which uses cookies for %2$s. Accept %2$s cookies to show it.', 'correct-cookie-consent' ), $label, $cat ),
			'accept' => __( 'Accept and show', 'correct-cookie-consent' ),
			/* translators: %s: service name. */
			'open'   => sprintf( __( 'Open on %s', 'correct-cookie-consent' ), $label ),
		);
	}

	/**
	 * Purpose for a cookie with no known purpose.
	 *
	 * @param string $cat Category key.
	 * @return string
	 */
	public static function generic_purpose( string $cat ): string {
		switch ( $cat ) {
			case 'necessary':
				return __( 'Used by the website to provide basic functionality.', 'correct-cookie-consent' );
			case 'preferences':
				return __( 'Used by the website to remember your choices.', 'correct-cookie-consent' );
			case 'statistics':
				return __( 'Used by the website for statistics.', 'correct-cookie-consent' );
			case 'marketing':
				return __( 'Used by the website for marketing.', 'correct-cookie-consent' );
			default:
				return __( 'Not yet classified.', 'correct-cookie-consent' );
		}
	}

	/**
	 * Cookie policy page sections, plain text.
	 *
	 * @param array $ctx Keys company, email, org_number, count.
	 * @return array<string, array{title:string, body:string}>
	 */
	public static function sections( array $ctx ): array {
		$company = isset( $ctx['company'] ) ? (string) $ctx['company'] : '';
		$email   = isset( $ctx['email'] ) ? (string) $ctx['email'] : '';
		$org     = isset( $ctx['org_number'] ) ? trim( (string) $ctx['org_number'] ) : '';
		$count   = isset( $ctx['count'] ) ? (int) $ctx['count'] : 0;

		$company_full = $company;
		if ( '' !== $org ) {
			/* translators: 1: company name, 2: organisation number. */
			$company_full = sprintf( __( '%1$s (org. no. %2$s)', 'correct-cookie-consent' ), $company, $org );
		}

		return array(
			'what'   => array(
				'title' => __( 'What are cookies?', 'correct-cookie-consent' ),
				'body'  => __( 'Cookies are small text files that are stored on your device when you visit a website. Some are necessary for the website to work; others are used for statistics or marketing and are only set if you accept them.', 'correct-cookie-consent' ),
			),
			'how'    => array(
				/* translators: %1$s: company name. */
				'title' => sprintf( __( 'How %1$s uses cookies', 'correct-cookie-consent' ), $company ),
				/* translators: %d: number of cookies. */
				'body'  => sprintf( _n( 'This website uses %d cookie, divided into the categories below. The list is updated automatically when the website is scanned.', 'This website uses %d cookies, divided into the categories below. The list is updated automatically when the website is scanned.', $count, 'correct-cookie-consent' ), $count ),
			),
			'manage' => array(
				'title' => __( 'How to manage cookies', 'correct-cookie-consent' ),
				'body'  => __( 'You can change your choice at any time using the button below or the cookie settings icon on the website. You can also set your browser to block or delete cookies. Note that some parts of the website may not work correctly if you block necessary cookies.', 'correct-cookie-consent' ),
			),
			'legal'  => array(
				'title' => __( 'Legal basis', 'correct-cookie-consent' ),
				'body'  => __( 'Necessary cookies are used under the Swedish Electronic Communications Act (2022:482), chapter 9, section 28, and do not require consent. All other cookies are only used with your consent under Article 6(1)(a) of the GDPR.', 'correct-cookie-consent' ),
			),
			'rights' => array(
				'title' => __( 'Your rights', 'correct-cookie-consent' ),
				/* translators: 1: company name, 2: contact email. */
				'body'  => sprintf( __( 'You can change or withdraw your consent at any time. If you have questions about how we use cookies, contact %1$s at %2$s. You also have the right to lodge a complaint with the Swedish Authority for Privacy Protection (IMY).', 'correct-cookie-consent' ), $company_full, $email ),
			),
		);
	}

	/**
	 * Declaration table strings. last_updated keeps its %s for the date.
	 *
	 * @return array<string, string>
	 */
	public static function declaration(): array {
		return array(
			'title'        => __( 'Cookie declaration', 'correct-cookie-consent' ),
			/* translators: %s: date. */
			'last_updated' => __( 'Last updated %s', 'correct-cookie-consent' ),
			'name'         => __( 'Name', 'correct-cookie-consent' ),
			'provider'     => __( 'Provider', 'correct-cookie-consent' ),
			'purpose'      => __( 'Purpose', 'correct-cookie-consent' ),
			'duration'     => __( 'Duration', 'correct-cookie-consent' ),
		);
	}

	/**
	 * "Your consent" box strings. accepted keeps its placeholders for the browser to fill.
	 *
	 * @return array<string, string>
	 */
	public static function consent_box(): array {
		return array(
			'title'      => __( 'Your consent', 'correct-cookie-consent' ),
			/* translators: 1: accepted categories, 2: date given, 3: consent ID. */
			'accepted'   => __( 'You have accepted: %1$s. Given %2$s · ID %3$s', 'correct-cookie-consent' ),
			'none'       => __( 'You have not made a choice yet.', 'correct-cookie-consent' ),
			/* translators: %s: cookie types in use that the visitor did not accept. */
			'declined'   => __( 'Declined: %s.', 'correct-cookie-consent' ),
			'withdraw'   => __( 'Withdraw', 'correct-cookie-consent' ),
			'change'     => __( 'Change settings', 'correct-cookie-consent' ),
			'table_link' => __( 'Change cookie settings', 'correct-cookie-consent' ),
		);
	}
}
