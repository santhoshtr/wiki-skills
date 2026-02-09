<?php
/**
 * Includable special page example for MyExtension.
 *
 * Includable special pages can be transcluded into wiki pages using
 * the syntax {{Special:PageName}} or {{Special:PageName/parameter}}.
 *
 * @file
 */

namespace MediaWiki\Extension\MyExtension\Specials;

use IncludableSpecialPage;

/**
 * Example includable special page.
 *
 * This special page can be:
 * 1. Viewed directly at Special:MyIncludable
 * 2. Transcluded into pages with {{Special:MyIncludable}}
 *
 * The output differs based on how the page is accessed.
 */
class SpecialMyIncludable extends IncludableSpecialPage {

	/**
	 * Constructor.
	 *
	 * Register the special page name. This must match the key
	 * in extension.json under "SpecialPages".
	 */
	public function __construct() {
		parent::__construct( 'MyIncludable' );
	}

	/**
	 * Main execution method.
	 *
	 * @param string|null $par Subpage parameter (the part after the slash)
	 */
	public function execute( $par = null ) {
		$out = $this->getOutput();

		// Check if page is being transcluded or viewed directly
		if ( $this->including() ) {
			// Transcluded: {{Special:MyIncludable}} or {{Special:MyIncludable/parameter}}
			$out->addWikiTextAsInterface( $this->getTransclusionOutput( $par ) );
		} else {
			// Viewed directly: Special:MyIncludable
			$this->setHeaders();
			$out->setPageTitle( $this->msg( 'myextension-includable-title' ) );
			$out->addWikiTextAsInterface( $this->getDirectViewOutput( $par ) );
		}
	}

	/**
	 * Generate output when transcluded into a page.
	 *
	 * This output should be concise and suitable for inclusion
	 * in another page's content.
	 *
	 * @param string|null $par Subpage parameter
	 * @return string Wikitext output
	 */
	private function getTransclusionOutput( $par ) {
		if ( $par ) {
			// Example: {{Special:MyIncludable/Item123}}
			return $this->msg( 'myextension-includable-transcluded-with-param', $par )->text();
		}

		// Example: {{Special:MyIncludable}}
		return $this->msg( 'myextension-includable-transcluded' )->text();
	}

	/**
	 * Generate output when viewed directly.
	 *
	 * This output can include forms, detailed information, and
	 * full page layout.
	 *
	 * @param string|null $par Subpage parameter
	 * @return string Wikitext output
	 */
	private function getDirectViewOutput( $par ) {
		$output = $this->msg( 'myextension-includable-intro' )->text() . "\n\n";

		// Show how to use this page
		$output .= "== " . $this->msg( 'myextension-includable-usage' )->text() . " ==\n";
		$output .= $this->msg( 'myextension-includable-usage-text' )->text() . "\n\n";
		$output .= "<code><nowiki>{{Special:MyIncludable}}</nowiki></code>\n\n";

		if ( $par ) {
			$output .= "== " . $this->msg( 'myextension-includable-param-header' )->text() . " ==\n";
			$output .= $this->msg( 'myextension-includable-param-text', $par )->text() . "\n\n";
		}

		// Example: Show some data
		$output .= "== " . $this->msg( 'myextension-includable-data-header' )->text() . " ==\n";
		$output .= $this->getDataList();

		return $output;
	}

	/**
	 * Generate a list of data items.
	 *
	 * @return string Wikitext list
	 */
	private function getDataList() {
		// Example data - in practice, query from database
		$items = [ 'Item 1', 'Item 2', 'Item 3' ];

		$output = '';
		foreach ( $items as $item ) {
			$output .= "* $item\n";
		}

		return $output;
	}
}
