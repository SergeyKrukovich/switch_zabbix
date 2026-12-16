<?php declare(strict_types = 0);

namespace Modules\SwitchPorts\Includes;

use Zabbix\Widgets\CWidgetForm;
use Zabbix\Widgets\Fields\CWidgetFieldMultiSelectOverrideHost;

class WidgetForm extends CWidgetForm {

	public function addFields(): self {
		return $this->addField(new CWidgetFieldMultiSelectOverrideHost());
	}
}
