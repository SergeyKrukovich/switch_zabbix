<?php declare(strict_types = 0);

/**
 * @var CView $this
 * @var array $data
 */

$source_hostids = $data['fields']['item_source_hostid']->getValue();
$source_hostid = $source_hostids ? reset($source_hostids) : null;
$get_item_field = static function(string $field_name) use ($data, $source_hostid): CWidgetFieldMultiSelectItemView {
	$field = new CWidgetFieldMultiSelectItemView($data['fields'][$field_name]);

	if ($source_hostid !== null) {
		$field
			->setPopupParameter('hostid', $source_hostid)
			->setPopupParameter('hide_host_filter', true);
	}

	return $field;
};

$form = (new CWidgetFormView($data))
	->addField(new CWidgetFieldMultiSelectOverrideHostView($data['fields']['override_hostid']))
	->addField(new CWidgetFieldMultiSelectHostView($data['fields']['item_source_hostid']))
	->addField($get_item_field('description_itemids'))
	->addField($get_item_field('status_itemids'))
	->addField($get_item_field('in_itemids'))
	->addField($get_item_field('out_itemids'))
	->addField($get_item_field('crc_itemids'))
	->includeJsFile('widget.edit.js.php')
	->addJavaScript('window.widget_switch_ports_form.init();')
	->show();
