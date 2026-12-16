<?php declare(strict_types = 0);

namespace Modules\SwitchPorts\Actions;

use API;
use CControllerDashboardWidgetView;
use CControllerResponseData;
use Manager;

class WidgetView extends CControllerDashboardWidgetView {

	protected function doAction(): void {
		$hostids = $this->fields_values['override_hostid'] ?? [];
		$hostid = is_array($hostids) ? reset($hostids) : $hostids;
		$ports = [];

		if ((!$this->isTemplateDashboard() || $hostids) && $hostid !== false && $hostid !== null
				&& $hostid !== '') {
			$items = API::Item()->get([
				'output' => ['itemid', 'name', 'key_', 'value_type', 'units'],
				'hostids' => [$hostid],
				'search' => ['key_' => 'net.if.'],
				'webitems' => true
			]);

			$interface_items = [];
			$item_types = [];

			foreach ($items as $item) {
				if (!preg_match('/^net\.if\.(status|in|out)\[[^\]]*?\.(\d+)\]$/', $item['key_'], $matches)) {
					continue;
				}

				$type = $matches[1];
				$index = $matches[2];

				if (!isset($ports[$index])) {
					$ports[$index] = [
						'label' => '',
						'status' => _('No data'),
						'status_class' => 'unknown',
						'in' => _('No data'),
						'out' => _('No data')
					];
				}

				if ($type === 'status') {
					$ports[$index]['label'] = preg_replace('/:\s*Operational status$/', '', $item['name']);
				}

				$interface_items[] = $item;
				$item_types[$item['itemid']] = [$type, $index];
			}

			if ($interface_items) {
				$last_values = Manager::History()->getLastValues($interface_items);

				foreach ($interface_items as $item) {
					[$type, $index] = $item_types[$item['itemid']];
					$value = $last_values[$item['itemid']][0]['value'] ?? null;

					if ($type === 'status') {
						[$ports[$index]['status'], $ports[$index]['status_class']] = $this->getStatus($value);
					}
					elseif ($value !== null) {
						$ports[$index][$type] = $this->formatTraffic($value, $item['units']);
					}
				}
			}

			foreach ($ports as $index => &$port) {
				if ($port['label'] === '') {
					$port['label'] = _s('Port %1$s', $index);
				}
			}
			unset($port);

			uasort($ports, static fn(array $a, array $b): int => strnatcasecmp($a['label'], $b['label']));
		}

		$this->setResponse(new CControllerResponseData([
			'name' => $this->getInput('name', $this->widget->getDefaultName()),
			'ports' => array_values($ports),
			'user' => [
				'debug_mode' => $this->getDebugMode()
			]
		]));
	}

	private function getStatus(?string $value): array {
		$statuses = [
			1 => [_('Up'), 'up'],
			2 => [_('Down'), 'down'],
			3 => [_('Testing'), 'warning'],
			4 => [_('Unknown'), 'unknown'],
			5 => [_('Dormant'), 'warning'],
			6 => [_('Not present'), 'down'],
			7 => [_('Lower layer down'), 'down']
		];

		return $value !== null && isset($statuses[(int) $value])
			? $statuses[(int) $value]
			: [_('No data'), 'unknown'];
	}

	private function formatTraffic(string $value, string $units): string {
		if (!is_numeric($value)) {
			return $value;
		}

		$number = (float) $value;

		if (strtolower($units) === 'bps') {
			$labels = ['bps', 'Kbps', 'Mbps', 'Gbps', 'Tbps'];
			$unit = 0;

			while (abs($number) >= 1000 && $unit < count($labels) - 1) {
				$number /= 1000;
				$unit++;
			}

			return rtrim(rtrim(number_format($number, 2, '.', ''), '0'), '.').' '.$labels[$unit];
		}

		return rtrim(rtrim(number_format($number, 2, '.', ''), '0'), '.').' '.$units;
	}
}
