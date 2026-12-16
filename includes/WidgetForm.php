<?php declare(strict_types = 0);

namespace Modules\SwitchPorts\Includes;

use Zabbix\Widgets\CWidgetForm;
use Zabbix\Widgets\Fields\{
	CWidgetFieldMultiSelectOverrideHost
};

class WidgetForm extends CWidgetForm {

	public function addFields(): self {
		return $this
			->addField(new CWidgetFieldMultiSelectOverrideHost())
			->addField((new CWidgetFieldItemReference('description_itemids', _('Port description items')))
				->setMultiple())
			->addField((new CWidgetFieldItemReference('status_itemids', _('Port status items')))
				->setMultiple())
			->addField((new CWidgetFieldItemReference('in_itemids', _('Incoming traffic items')))
				->setMultiple())
			->addField((new CWidgetFieldItemReference('out_itemids', _('Outgoing traffic items')))
				->setMultiple())
			->addField((new CWidgetFieldItemReference('crc_itemids', _('CRC items')))
				->setMultiple());
	}
}
