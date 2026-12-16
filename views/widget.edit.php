<?php declare(strict_types = 0);

/**
 * @var CView $this
 * @var array $data
 */

$form = (new CWidgetFormView($data))
	->addField(new CWidgetFieldMultiSelectHostView($data['fields']['hostid']))
	->show();
