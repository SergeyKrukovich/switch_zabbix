<?php declare(strict_types = 0);

namespace Modules\SwitchPorts\Includes;

use Zabbix\Widgets\CWidgetForm;
use Zabbix\Widgets\CWidgetField;
use Zabbix\Widgets\Fields\{
	CWidgetFieldMultiSelectHost,
	CWidgetFieldMultiSelectItem,
	CWidgetFieldMultiSelectOverrideHost
};

class WidgetForm extends CWidgetForm {

	public function addFields(): self {
		return $this
			->addField(new CWidgetFieldMultiSelectOverrideHost())
			->addField((new CWidgetFieldMultiSelectHost('item_source_hostid', _('Item source host')))
				->setMultiple(false)
				->setFlags(CWidgetField::FLAG_NOT_EMPTY | CWidgetField::FLAG_LABEL_ASTERISK))
			->addField((new CWidgetFieldMultiSelectItem('description_itemids', _('Port description items')))
				->setMultiple())
			->addField((new CWidgetFieldMultiSelectItem('status_itemids', _('Port status items')))
				->setMultiple())
			->addField((new CWidgetFieldMultiSelectItem('in_itemids', _('Incoming traffic items')))
				->setMultiple())
			->addField((new CWidgetFieldMultiSelectItem('out_itemids', _('Outgoing traffic items')))
				->setMultiple())
			->addField((new CWidgetFieldMultiSelectItem('crc_itemids', _('CRC items')))
				->setMultiple());
	}
}
