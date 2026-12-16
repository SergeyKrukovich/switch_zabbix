<?php declare(strict_types = 0);

/**
 * @var CView $this
 * @var array $data
 */

$get_item_field = static function(string $field_name) use ($data): CWidgetFieldMultiSelectItemView {
	$field = new CWidgetFieldMultiSelectItemView($data['fields'][$field_name]);

	$field
		->setPopupParameter('hostid', '')
		->setPopupParameter('hide_host_filter', false)
		->setPopupParameter('real_hosts', true)
		->setPopupParameter('resolve_macros', true);

	return $field;
};

$form = (new CWidgetFormView($data))
	->addField(new CWidgetFieldMultiSelectOverrideHostView($data['fields']['override_hostid']))
	->addField($get_item_field('description_itemids'))
	->addField($get_item_field('status_itemids'))
	->addField($get_item_field('in_itemids'))
	->addField($get_item_field('out_itemids'))
	->addField($get_item_field('crc_itemids'))
	->show();
