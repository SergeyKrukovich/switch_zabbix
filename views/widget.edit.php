<?php declare(strict_types = 0);

use Modules\SwitchPorts\Includes\CWidgetFieldHoverRowsView;

/**
 * @var CView $this
 * @var array $data
 */

class CWidgetFieldItemReferenceView extends CWidgetFieldMultiSelectItemView {

	protected function getPopupParameters(): array {
		$parameters = parent::getPopupParameters();
		unset($parameters['hide_host_filter']);

		return $parameters;
	}
}

$get_item_field = static function(string $field_name) use ($data): CWidgetFieldItemReferenceView {
	$field = new CWidgetFieldItemReferenceView($data['fields'][$field_name]);

	return $field
		->setPopupParameter('hostid', '')
		->setPopupParameter('real_hosts', true)
		->setPopupParameter('resolve_macros', true);
};

$hover_items = [];
$hover_itemids = $data['fields']['hover_itemids']->getValue();
$hover_item_field = $get_item_field('hover_itemids');

if ($hover_itemids) {
	$items = API::Item()->get([
		'output' => ['itemid', 'name', 'key_'],
		'selectHosts' => ['name'],
		'itemids' => $hover_itemids,
		'webitems' => true
	]);

	foreach ($items as $item) {
		$host_name = $item['hosts'][0]['name'] ?? '';
		$hover_items[$item['itemid']] = $host_name !== ''
			? $host_name.NAME_DELIMITER.$item['name'].' ['.$item['key_'].']'
			: $item['name'].' ['.$item['key_'].']';
	}
}

$form = (new CWidgetFormView($data))
	->addField(new CWidgetFieldMultiSelectOverrideHostView($data['fields']['override_hostid']))
	->addField($get_item_field('description_itemids'))
	->addField(new CWidgetFieldSelectView($data['fields']['label_mode']))
	->addField(new CWidgetFieldSelectView($data['fields']['label_tag']))
	->addField($get_item_field('status_itemids'))
	->addField($get_item_field('in_itemids'))
	->addField($get_item_field('out_itemids'))
	->addField($get_item_field('crc_itemids'))
	->addField($hover_item_field)
	->includeJsFile('widget.edit.js.php')
	->addField(new CWidgetFieldHoverRowsView(
		$data['fields']['hover_rows'],
		$hover_items,
		$hover_item_field->getId()
	))
	->addField(new CWidgetFieldIntegerBoxView($data['fields']['columns']))
	->show();
