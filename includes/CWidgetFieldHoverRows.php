<?php declare(strict_types = 0);

namespace Modules\SwitchPorts\Includes;

use API;
use Zabbix\Widgets\CWidgetField;

class CWidgetFieldHoverRows extends CWidgetField {

	public const DEFAULT_VIEW = CWidgetFieldHoverRowsView::class;
	public const MAX_ROWS = 20;

	public function __construct(string $name, ?string $label, array $default = []) {
		parent::__construct($name, $label);

		$this
			->setDefault($default)
			->setValidationRules(['type' => API_OBJECTS, 'length' => self::MAX_ROWS, 'fields' => [
				'label' => ['type' => API_STRING_UTF8, 'length' => 255],
				'itemid' => ['type' => API_STRING_UTF8, 'length' => 20]
			]]);
	}

	public function getValue() {
		$value = parent::getValue();

		if (!is_array($value)) {
			return $value;
		}

		return array_values(array_filter($value, static fn($row): bool => !is_array($row)
			|| ($row['label'] ?? '') !== '' || ($row['itemid'] ?? '') !== ''
		));
	}

	public function validate(bool $strict = false): array {
		$errors = parent::validate($strict);

		if ($errors) {
			return $errors;
		}

		$rows = $this->getValue();

		foreach ($rows as $row) {
			if (trim($row['label']) === '' || trim($row['itemid']) === ''
					|| !ctype_digit((string) $row['itemid']) || (int) $row['itemid'] < 1) {
				$errors[] = _s('Invalid parameter "%1$s": %2$s.', $this->getErrorLabel(),
					_('each row must have a label and a selected item')
				);
				break;
			}
		}

		if (!$errors && $rows) {
			$itemids = array_values(array_unique(array_column($rows, 'itemid')));
			$items = API::Item()->get([
				'output' => ['itemid', 'key_'],
				'itemids' => $itemids,
				'webitems' => true,
				'preservekeys' => true
			]);

			foreach ($rows as $row) {
				$item = $items[$row['itemid']] ?? null;

				if (!$item || !preg_match('/^(.*\[.*?)(\d+)(\])$/', $item['key_'])) {
					$errors[] = _s('Invalid parameter "%1$s": %2$s.', $this->getErrorLabel(),
						_('selected item key must end with a numeric port index in square brackets')
					);
					break;
				}
			}
		}

		return $errors;
	}

	public function toApi(array &$widget_fields = []): void {
		$rows = $this->getValue();

		if (!$rows) {
			$rows = [['label' => '', 'itemid' => '']];
		}

		foreach ($rows as $index => $row) {
			foreach (['label', 'itemid'] as $name) {
				$widget_fields[] = [
					'type' => ZBX_WIDGET_FIELD_TYPE_STR,
					'name' => $this->name.'.'.$index.'.'.$name,
					'value' => $row[$name]
				];
			}
		}
	}
}
