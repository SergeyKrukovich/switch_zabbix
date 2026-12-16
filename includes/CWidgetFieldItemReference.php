<?php declare(strict_types = 0);

namespace Modules\SwitchPorts\Includes;

use API;
use Zabbix\Widgets\Fields\CWidgetFieldMultiSelectItem;

class CWidgetFieldItemReference extends CWidgetFieldMultiSelectItem {

	public function validate(bool $strict = false): array {
		$errors = [];

		foreach ($this->getValue() as $itemid) {
			if (!is_scalar($itemid) || !ctype_digit((string) $itemid) || (int) $itemid < 1) {
				$errors[] = _s('Invalid parameter "%1$s": %2$s.', $this->getErrorLabel(),
					_('item ID must be a positive integer')
				);
				break;
			}
		}

		return $errors;
	}

	public function toApi(array &$widget_fields = []): void {
		foreach (array_values($this->getValue()) as $index => $itemid) {
			$widget_fields[] = [
				'type' => ZBX_WIDGET_FIELD_TYPE_STR,
				'name' => $this->getName().'.'.$index,
				'value' => (string) $itemid
			];
		}
	}

	public function setValuesCaptions(array $captions): self {
		$itemids = array_values(array_filter($this->getValue(),
			static fn($itemid): bool => is_scalar($itemid) && ctype_digit((string) $itemid)
		));
		$item_captions = [];

		if ($itemids) {
			$items = API::Item()->get([
				'output' => ['name'],
				'selectHosts' => ['name'],
				'itemids' => $itemids,
				'webitems' => true,
				'preservekeys' => true
			]);

			foreach ($items as $itemid => $item) {
				$item_captions[$itemid] = [
					'id' => $itemid,
					'name' => $item['name'],
					'prefix' => $item['hosts'][0]['name'].NAME_DELIMITER
				];
			}
		}

		return parent::setValuesCaptions([
			ZBX_WIDGET_FIELD_TYPE_STR => $item_captions
		]);
	}
}
