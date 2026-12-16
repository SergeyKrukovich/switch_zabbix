<?php declare(strict_types = 0);

/**
 * @var CView $this
 * @var array $data
 */

class CWidgetFieldMultiSelectItemSourceView extends CWidgetFieldMultiSelectItemView {

	protected function getPopupParameters(): array {
		$parameters = parent::getPopupParameters();
		unset($parameters['hide_host_filter']);

		return $parameters;
	}
}

$get_item_field = static function(string $field_name) use ($data): CWidgetFieldMultiSelectItemSourceView {
	return (new CWidgetFieldMultiSelectItemSourceView($data['fields'][$field_name]))
		->setPopupParameter('hostid', '')
		->setPopupParameter('real_hosts', true)
		->setPopupParameter('resolve_macros', true);
};

$form = (new CWidgetFormView($data))
	->addField(new CWidgetFieldMultiSelectOverrideHostView($data['fields']['override_hostid']))
	->addField($get_item_field('description_itemids'))
	->addField($get_item_field('status_itemids'))
	->addField($get_item_field('in_itemids'))
	->addField($get_item_field('out_itemids'))
	->addField($get_item_field('crc_itemids'))
	->show();
