<?php declare(strict_types = 0);

/**
 * @var CView $this
 * @var array $data
 */

$form = (new CWidgetFormView($data))
	->addField(new CWidgetFieldMultiSelectOverrideHostView($data['fields']['override_hostid']))
	->addField(new CWidgetFieldMultiSelectItemView($data['fields']['description_itemids']))
	->addField(new CWidgetFieldMultiSelectItemView($data['fields']['status_itemids']))
	->addField(new CWidgetFieldMultiSelectItemView($data['fields']['in_itemids']))
	->addField(new CWidgetFieldMultiSelectItemView($data['fields']['out_itemids']))
	->addField(new CWidgetFieldMultiSelectItemView($data['fields']['crc_itemids']))
	->show();
