<?php
/**
 * Example custom page action for MyExtension.
 *
 * Actions add new tabs and functionality to wiki pages,
 * similar to "edit", "history", or "delete".
 *
 * @file
 */

namespace MediaWiki\Extension\MyExtension\Actions;

use FormlessAction;

/**
 * Custom action example.
 *
 * This action appears as a tab on pages and performs custom logic.
 * Extend FormlessAction for simple actions or FormAction for actions with forms.
 */
class MyCustomAction extends FormlessAction {

	/**
	 * Return the action name.
	 *
	 * @return string Action identifier (must match extension.json registration)
	 */
	public function getName() {
		return 'myaction';
	}

	/**
	 * Return the subtitle displayed under the page title.
	 *
	 * @return string Empty string to disable subtitle
	 */
	protected function getDescription() {
		// Return empty string to disable subtitle, or return a message
		return '';
	}

	/**
	 * Return null for FormlessAction.
	 *
	 * @return null
	 */
	public function onView() {
		return null;
	}

	/**
	 * Main execution method - display action output.
	 */
	public function show() {
		// Call parent to set up page headers
		parent::show();

		$out = $this->getContext()->getOutput();
		$title = $this->getTitle();

		// Add your action's output
		$out->addWikiTextAsInterface(
			$this->msg( 'myextension-action-intro', $title->getPrefixedText() )->text()
		);

		// Example: Display page information
		$out->addHTML( '<div class="myextension-action-info">' );
		$out->addWikiTextAsInterface(
			'* Page ID: ' . $title->getArticleID() . "\n" .
			'* Namespace: ' . $title->getNamespace() . "\n" .
			'* Length: ' . $title->getLength() . ' bytes'
		);
		$out->addHTML( '</div>' );

		// Example: Add a form or interactive elements
		$out->addHTML( $this->buildActionForm() );
	}

	/**
	 * Build action-specific form.
	 *
	 * @return string HTML form
	 */
	private function buildActionForm() {
		$title = $this->getTitle();

		return \Html::rawElement( 'form', [
			'method' => 'post',
			'action' => $title->getLocalURL( 'action=myaction' ),
		],
			\Html::element( 'input', [
				'type' => 'text',
				'name' => 'myfield',
				'placeholder' => $this->msg( 'myextension-action-input-placeholder' )->text(),
			] ) .
			\Html::element( 'button', [
				'type' => 'submit',
			], $this->msg( 'myextension-action-submit' )->text() )
		);
	}
}
