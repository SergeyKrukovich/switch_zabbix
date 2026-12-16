<?php declare(strict_types = 0);

namespace Modules\SwitchPorts;

use Zabbix\Core\CWidget;

class Widget extends CWidget {

	public const LABEL_PORT_NUMBER = 0;
	public const LABEL_ITEM_TAG = 1;

	public const METRIC_IN = 1;
	public const METRIC_OUT = 2;
	public const METRIC_CRC = 3;

	public function getDefaultName(): string {
		return _('Switch ports');
	}
}
