<?php declare(strict_types = 0);

namespace Modules\SwitchPorts\Includes;

use Zabbix\Widgets\CWidgetForm;
use Zabbix\Widgets\Fields\CWidgetField;
use Zabbix\Widgets\Fields\CWidgetFieldMultiSelectHost;

class WidgetForm extends CWidgetForm {

	public function addFields(): self {
		return $this->addField(
			(new CWidgetFieldMultiSelectHost('hostid', _('Host')))
				->setMultiple(false)
				->setFlags(CWidgetField::FLAG_NOT_EMPTY | CWidgetField::FLAG_LABEL_ASTERISK)
		);
	}
}
