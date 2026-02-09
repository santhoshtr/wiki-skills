<?php
/**
 * Example special page for MediaWiki extension
 * 
 * Demonstrates common special page patterns including:
 * - Form handling
 * - Permission checking
 * - Database operations
 * - Output formatting
 */

namespace MediaWiki\Extension\MyExtension\Specials;

use Html;
use HTMLForm;
use PermissionsError;
use SpecialPage;

/**
 * Special page that provides a form interface for users
 */
class SpecialMyPage extends SpecialPage {
	
	/**
	 * Constructor
	 */
	public function __construct() {
		// First parameter: page name (becomes Special:MyPage)
		// Second parameter: required user right (optional)
		parent::__construct( 'MyPage', 'myextension-use' );
	}
	
	/**
	 * Main execution function
	 * 
	 * @param string|null $subPage Sub-page parameter
	 */
	public function execute( $subPage ) {
		// Set page title and add output page header
		$this->setHeaders();
		
		// Check user permissions
		$this->checkPermissions();
		
		// Get output and context objects
		$out = $this->getOutput();
		$request = $this->getRequest();
		$user = $this->getUser();
		
		// Set page title (translatable message)
		$out->setPageTitle( $this->msg( 'myextension-mypage-title' ) );
		
		// Add help link
		$this->addHelpLink( 'Extension:MyExtension' );
		
		// Add introduction text
		$out->addWikiMsg( 'myextension-mypage-intro' );
		
		// Determine what to show based on subpage
		if ( $subPage === 'list' ) {
			$this->showList();
		} elseif ( $subPage === 'view' && $request->getInt( 'id' ) ) {
			$this->showItem( $request->getInt( 'id' ) );
		} else {
			$this->showForm();
		}
	}
	
	/**
	 * Show the main form
	 */
	private function showForm() {
		$formDescriptor = [
			'name' => [
				'type' => 'text',
				'label-message' => 'myextension-form-name',
				'required' => true,
				'help-message' => 'myextension-form-name-help',
			],
			'description' => [
				'type' => 'textarea',
				'label-message' => 'myextension-form-description',
				'rows' => 5,
			],
			'category' => [
				'type' => 'select',
				'label-message' => 'myextension-form-category',
				'options-messages' => [
					'myextension-category-general' => 'general',
					'myextension-category-special' => 'special',
					'myextension-category-other' => 'other',
				],
				'default' => 'general',
			],
			'enabled' => [
				'type' => 'check',
				'label-message' => 'myextension-form-enabled',
				'default' => true,
			],
		];
		
		$htmlForm = HTMLForm::factory( 'ooui', $formDescriptor, $this->getContext() );
		$htmlForm
			->setSubmitTextMsg( 'myextension-form-submit' )
			->setSubmitCallback( [ $this, 'onSubmit' ] )
			->show();
	}
	
	/**
	 * Form submission callback
	 * 
	 * @param array $data Form data
	 * @return bool|string True on success, error message on failure
	 */
	public function onSubmit( array $data ) {
		$user = $this->getUser();
		$dbw = wfGetDB( DB_PRIMARY );
		
		// Validate input
		if ( strlen( $data['name'] ) < 3 ) {
			return $this->msg( 'myextension-error-name-too-short' )->text();
		}
		
		// Insert into database
		$dbw->insert(
			'myextension_items',
			[
				'item_name' => $data['name'],
				'item_description' => $data['description'],
				'item_category' => $data['category'],
				'item_enabled' => $data['enabled'] ? 1 : 0,
				'item_user_id' => $user->getId(),
				'item_created' => $dbw->timestamp(),
			],
			__METHOD__
		);
		
		$itemId = $dbw->insertId();
		
		// Show success message
		$this->getOutput()->addWikiMsg(
			'myextension-success-created',
			$itemId,
			$data['name']
		);
		
		// Add link to view item
		$this->getOutput()->addHTML(
			Html::element( 'a', [
				'href' => $this->getPageTitle( 'view' )->getLocalURL( [ 'id' => $itemId ] ),
			], $this->msg( 'myextension-view-item' )->text() )
		);
		
		return true;
	}
	
	/**
	 * Show list of items
	 */
	private function showList() {
		$out = $this->getOutput();
		$dbr = wfGetDB( DB_REPLICA );
		
		// Query items
		$result = $dbr->select(
			'myextension_items',
			[ 'item_id', 'item_name', 'item_category', 'item_created' ],
			[],
			__METHOD__,
			[
				'ORDER BY' => 'item_created DESC',
				'LIMIT' => 50,
			]
		);
		
		if ( $result->numRows() === 0 ) {
			$out->addWikiMsg( 'myextension-list-empty' );
			return;
		}
		
		// Build table
		$html = Html::openElement( 'table', [ 'class' => 'wikitable' ] );
		$html .= Html::openElement( 'tr' );
		$html .= Html::element( 'th', [], $this->msg( 'myextension-list-id' )->text() );
		$html .= Html::element( 'th', [], $this->msg( 'myextension-list-name' )->text() );
		$html .= Html::element( 'th', [], $this->msg( 'myextension-list-category' )->text() );
		$html .= Html::element( 'th', [], $this->msg( 'myextension-list-created' )->text() );
		$html .= Html::closeElement( 'tr' );
		
		foreach ( $result as $row ) {
			$html .= Html::openElement( 'tr' );
			$html .= Html::element( 'td', [], $row->item_id );
			$html .= Html::rawElement( 'td', [],
				Html::element( 'a', [
					'href' => $this->getPageTitle( 'view' )->getLocalURL( [ 'id' => $row->item_id ] ),
				], $row->item_name )
			);
			$html .= Html::element( 'td', [], $row->item_category );
			$html .= Html::element( 'td', [],
				$this->getLanguage()->timeanddate( $row->item_created )
			);
			$html .= Html::closeElement( 'tr' );
		}
		
		$html .= Html::closeElement( 'table' );
		$out->addHTML( $html );
	}
	
	/**
	 * Show individual item
	 * 
	 * @param int $itemId Item ID
	 */
	private function showItem( $itemId ) {
		$out = $this->getOutput();
		$dbr = wfGetDB( DB_REPLICA );
		
		// Fetch item
		$row = $dbr->selectRow(
			'myextension_items',
			'*',
			[ 'item_id' => $itemId ],
			__METHOD__
		);
		
		if ( !$row ) {
			$out->addWikiMsg( 'myextension-error-not-found' );
			return;
		}
		
		// Display item
		$out->setPageTitle( $this->msg( 'myextension-item-title', $row->item_name ) );
		
		$html = Html::openElement( 'dl' );
		$html .= Html::element( 'dt', [], $this->msg( 'myextension-item-id' )->text() );
		$html .= Html::element( 'dd', [], $row->item_id );
		$html .= Html::element( 'dt', [], $this->msg( 'myextension-item-name' )->text() );
		$html .= Html::element( 'dd', [], $row->item_name );
		$html .= Html::element( 'dt', [], $this->msg( 'myextension-item-description' )->text() );
		$html .= Html::element( 'dd', [], $row->item_description ?: $this->msg( 'myextension-item-no-description' )->text() );
		$html .= Html::element( 'dt', [], $this->msg( 'myextension-item-category' )->text() );
		$html .= Html::element( 'dd', [], $row->item_category );
		$html .= Html::element( 'dt', [], $this->msg( 'myextension-item-created' )->text() );
		$html .= Html::element( 'dd', [],
			$this->getLanguage()->timeanddate( $row->item_created )
		);
		$html .= Html::closeElement( 'dl' );
		
		$out->addHTML( $html );
	}
	
	/**
	 * Group special page under "other"
	 * 
	 * @return string Group name
	 */
	protected function getGroupName() {
		return 'other';
	}
	
	/**
	 * Whether this page is listed on Special:SpecialPages
	 * 
	 * @return bool
	 */
	public function isListed() {
		return true;
	}
}
