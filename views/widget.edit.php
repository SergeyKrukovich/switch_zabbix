<?php declare(strict_types = 0);

/**
 * @var CView $this
 * @var array $data
 */

$form = (new CWidgetFormView($data))
	->addField(new CWidgetFieldMultiSelectOverrideHostView($data['fields']['override_hostid']))
	->show();
