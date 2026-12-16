<?php declare(strict_types = 0);

namespace Modules\SwitchPorts\Includes;

use API;
use Zabbix\Widgets\CWidgetForm;
use Zabbix\Widgets\Fields\{
	CWidgetFieldCheckBoxList,
	CWidgetFieldIntegerBox,
	CWidgetFieldSelect,
	CWidgetFieldMultiSelectOverrideHost
};
use Modules\SwitchPorts\Widget;

class WidgetForm extends CWidgetForm {

	public function addFields(): self {
		return $this
			->addField(new CWidgetFieldMultiSelectOverrideHost())
			->addField((new CWidgetFieldItemReference('description_itemids', _('Port description items')))
				->setMultiple())
			->addField(
				(new CWidgetFieldSelect('label_mode', _('Port label'), [
					Widget::LABEL_PORT_NUMBER => _('Port number'),
					Widget::LABEL_ITEM_TAG => _('Item tag value')
				]))->setDefault(Widget::LABEL_PORT_NUMBER)
			)
			->addField(new CWidgetFieldTagSelect('label_tag', _('Port label tag'), $this->getDescriptionTags())
				->setDefault(''))
			->addField((new CWidgetFieldItemReference('status_itemids', _('Port status items')))
				->setMultiple())
			->addField((new CWidgetFieldItemReference('in_itemids', _('Incoming traffic items')))
				->setMultiple())
			->addField((new CWidgetFieldItemReference('out_itemids', _('Outgoing traffic items')))
				->setMultiple())
			->addField((new CWidgetFieldItemReference('crc_itemids', _('CRC items')))
				->setMultiple())
			->addField(
				(new CWidgetFieldCheckBoxList('visible_metrics', _('Show on hover'), [
					Widget::METRIC_IN => _('Incoming traffic'),
					Widget::METRIC_OUT => _('Outgoing traffic'),
					Widget::METRIC_CRC => _('CRC')
				]))->setDefault([Widget::METRIC_IN, Widget::METRIC_OUT, Widget::METRIC_CRC])
			)
			->addField((new CWidgetFieldIntegerBox('columns', _('Ports per row'), 1, 12))->setDefault(12));
	}

	private function getDescriptionTags(): array {
		$itemids = $this->values['description_itemids'] ?? [];

		if (!$itemids) {
			return ['' => _('Select a description item first')];
		}

		$items = API::Item()->get([
			'output' => ['itemid'],
			'itemids' => $itemids,
			'selectTags' => ['tag', 'value'],
			'webitems' => true
		]);
		$tags = [];

		foreach ($items as $item) {
			foreach ($item['tags'] as $tag) {
				if ($tag['tag'] !== '') {
					$tags[$tag['tag']] = $tag['tag'];
				}
			}
		}

		ksort($tags, SORT_NATURAL | SORT_FLAG_CASE);

		return ['' => _('Select tag')] + $tags;
	}
}
