<?php declare(strict_types = 0);

namespace Modules\SwitchPorts\Includes;

use API;
use Zabbix\Widgets\CWidgetForm;
use Zabbix\Widgets\Fields\{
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
			->addField((new CWidgetFieldItemReference('hover_itemids', _('Hover data items')))
				->setMultiple()
				->setDefault($this->getDefaultHoverItemIds()))
			->addField(new CWidgetFieldHoverRows('hover_rows', _('Show on hover'), $this->getDefaultHoverRows()))
			->addField((new CWidgetFieldIntegerBox('columns', _('Ports per row'), 1, 12))->setDefault(12));
	}

	private function getDefaultHoverRows(): array {
		if (array_key_exists('hover_rows', $this->values)) {
			return [];
		}

		$visible_metrics = $this->values['visible_metrics']
			?? [Widget::METRIC_IN, Widget::METRIC_OUT, Widget::METRIC_CRC];
		$metric_fields = [
			Widget::METRIC_IN => ['in_itemids', _('In')],
			Widget::METRIC_OUT => ['out_itemids', _('Out')],
			Widget::METRIC_CRC => ['crc_itemids', _('CRC')]
		];
		$itemids = [];
		$rows = [];

		foreach ($metric_fields as $metric => [$field, $label]) {
			if (!in_array($metric, $visible_metrics)) {
				continue;
			}

			foreach ($this->values[$field] ?? [] as $itemid) {
				$itemids[] = (string) $itemid;
				$rows[(string) $itemid] = ['label' => $label];
			}
		}

		if (!$itemids) {
			return [];
		}

		$items = API::Item()->get([
			'output' => ['itemid'],
			'itemids' => $itemids,
			'webitems' => true
		]);

		foreach ($items as $item) {
			if (isset($rows[$item['itemid']])) {
				$rows[$item['itemid']]['itemid'] = $item['itemid'];
			}
		}

		return array_values($rows);
	}

	private function getDefaultHoverItemIds(): array {
		$itemids = [];

		foreach (['in_itemids', 'out_itemids', 'crc_itemids'] as $field) {
			$itemids = array_merge($itemids, $this->values[$field] ?? []);
		}

		return array_values(array_unique($itemids));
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
