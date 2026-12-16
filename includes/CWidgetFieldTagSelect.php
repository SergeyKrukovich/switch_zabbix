<?php declare(strict_types = 0);

namespace Modules\SwitchPorts\Includes;

use Zabbix\Widgets\Fields\CWidgetFieldSelect;

class CWidgetFieldTagSelect extends CWidgetFieldSelect {

	public function __construct(string $name, string $label, array $values) {
		parent::__construct($name, $label, $values);
		$this->setSaveType(ZBX_WIDGET_FIELD_TYPE_STR);
	}

	protected function getValidationRules(bool $strict = false): array {
		return ['type' => API_STRING_UTF8];
	}
}
