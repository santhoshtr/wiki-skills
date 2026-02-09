<?php
/**
 * API query list module example for MyExtension.
 *
 * List modules return lists of pages, users, or other items.
 * They are registered under APIListModules and accessed via action=query&list=mylist.
 *
 * @file
 */

namespace MediaWiki\Extension\MyExtension\Api;

use ApiQueryBase;
use ApiBase;

/**
 * API query list module example.
 *
 * This module extends ApiQueryBase and provides a list of items.
 * It uses a parameter prefix ('ml' in this example) to avoid conflicts.
 *
 * Usage: api.php?action=query&list=mylist&mllimit=10
 */
class ApiQueryMyList extends ApiQueryBase {

	/**
	 * Constructor.
	 *
	 * @param \ApiQuery $query Main query object
	 * @param string $moduleName Module name (from extension.json)
	 */
	public function __construct( $query, $moduleName ) {
		// Third parameter is the prefix for this module's parameters
		parent::__construct( $query, $moduleName, 'ml' );
	}

	/**
	 * Execute the query.
	 *
	 * This method retrieves data and adds it to the API result.
	 */
	public function execute() {
		$params = $this->extractRequestParams();

		// Access parameters using the prefix: $params['limit'], $params['filter'], etc.
		$limit = $params['limit'];
		$filter = $params['filter'];

		// Example: Query your extension's data
		$db = $this->getDB();
		$res = $db->select(
			'myextension_table',
			[ 'item_id', 'item_name', 'item_value' ],
			$filter ? [ 'item_name' . $db->buildLike( $filter, $db->anyString() ) ] : [],
			__METHOD__,
			[
				'LIMIT' => $limit,
				'ORDER BY' => 'item_id DESC',
			]
		);

		// Build result array
		$items = [];
		foreach ( $res as $row ) {
			$items[] = [
				'id' => (int)$row->item_id,
				'name' => $row->item_name,
				'value' => $row->item_value,
			];
		}

		// Add result to API output
		$result = $this->getResult();
		$result->addValue( [ 'query', $this->getModuleName() ], 'items', $items );
		$result->addIndexedTagName( [ 'query', $this->getModuleName(), 'items' ], 'item' );
	}

	/**
	 * Define allowed parameters.
	 *
	 * @return array Parameter definitions
	 */
	public function getAllowedParams() {
		return [
			'limit' => [
				ApiBase::PARAM_TYPE => 'integer',
				ApiBase::PARAM_DFLT => 10,
				ApiBase::PARAM_MIN => 1,
				ApiBase::PARAM_MAX => ApiBase::LIMIT_BIG1,
				ApiBase::PARAM_MAX2 => ApiBase::LIMIT_BIG2,
			],
			'filter' => [
				ApiBase::PARAM_TYPE => 'string',
			],
			'prop' => [
				ApiBase::PARAM_TYPE => [ 'id', 'name', 'value' ],
				ApiBase::PARAM_DFLT => 'id|name|value',
				ApiBase::PARAM_ISMULTI => true,
			],
		];
	}

	/**
	 * Define example queries for API help.
	 *
	 * @return array Example queries with message keys
	 */
	protected function getExamplesMessages() {
		return [
			'action=query&list=mylist'
				=> 'apihelp-query+mylist-example-1',
			'action=query&list=mylist&mllimit=5&mlfilter=test'
				=> 'apihelp-query+mylist-example-2',
		];
	}
}
