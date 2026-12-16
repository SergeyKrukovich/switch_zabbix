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
		$host_name = '';
		$host_ip = '';
		$host_sysdescr = '';

		if ((!$this->isTemplateDashboard() || $hostids) && $hostid !== false && $hostid !== null
				&& $hostid !== '') {
			$hosts = API::Host()->get([
				'output' => ['hostid', 'name'],
				'hostids' => [$hostid],
				'selectInterfaces' => ['ip', 'main']
			]);
			$host = reset($hosts);

			if ($host) {
				$host_name = $host['name'];
				$interfaces = $host['interfaces'];

				usort($interfaces, static fn(array $a, array $b): int => (int) $b['main'] <=> (int) $a['main']);

				foreach ($interfaces as $interface) {
					if ($interface['ip'] !== '') {
						$host_ip = $interface['ip'];
						break;
					}
				}
			}

			$sysdescr_items = API::Item()->get([
				'output' => ['itemid', 'value_type'],
				'hostids' => [$hostid],
				'filter' => ['key_' => 'sysDescr.0'],
				'webitems' => true
			]);

			if ($sysdescr_items) {
				$sysdescr_item = reset($sysdescr_items);
				$sysdescr_values = Manager::History()->getLastValues([$sysdescr_item]);
				$host_sysdescr = $sysdescr_values[$sysdescr_item['itemid']][0]['value'] ?? '';
			}

			$item_fields = [
				'description' => 'description_itemids',
				'status' => 'status_itemids',
				'in' => 'in_itemids',
				'out' => 'out_itemids',
				'crc' => 'crc_itemids'
			];
			$selected_itemids = [];

			foreach ($item_fields as $field) {
				$selected_itemids = array_merge($selected_itemids, $this->fields_values[$field] ?? []);
			}

			$selected_itemids = array_values(array_unique($selected_itemids));
			$selected_items = $selected_itemids
				? API::Item()->get([
					'output' => ['itemid', 'key_'],
					'itemids' => $selected_itemids,
					'webitems' => true
				])
				: [];
			$selected_patterns = [];

			foreach ($item_fields as $type => $field) {
				$field_itemids = $this->fields_values[$field] ?? [];
				$selected_patterns[$type] = [];

				foreach ($selected_items as $item) {
					if (in_array($item['itemid'], $field_itemids)
							&& ($pattern = $this->getItemPattern($item['key_'])) !== null) {
						$selected_patterns[$type][$pattern] = true;
					}
				}
			}

			$items = API::Item()->get([
				'output' => ['itemid', 'name', 'key_', 'value_type', 'units'],
				'hostids' => [$hostid],
				'webitems' => true
			]);

			$interface_items = [];
			$item_types = [];

			foreach ($items as $item) {
				$pattern = $this->getItemPattern($item['key_']);

				if ($pattern === null) {
					continue;
				}

				$index = $this->getItemIndex($item['key_']);
				$matched_types = [];

				foreach ($selected_patterns as $type => $patterns) {
					if (isset($patterns[$pattern])) {
						$matched_types[] = $type;
					}
				}

				if (!$matched_types) {
					continue;
				}

				if (!isset($ports[$index])) {
					$ports[$index] = [
						'label' => _s('Port %1$s', $index),
						'description' => '',
						'status' => _('No data'),
						'status_class' => 'unknown',
						'in' => _('No data'),
						'out' => _('No data'),
						'crc' => _('No data')
					];
				}

				foreach ($matched_types as $type) {
					if ($type === 'status') {
						$ports[$index]['label'] = preg_replace('/:\s*Operational status$/', '', $item['name']);
					}

					$interface_items[$item['itemid']] = $item;
					$item_types[$item['itemid']][] = [$type, $index];
				}
			}

			if ($interface_items) {
				$last_values = Manager::History()->getLastValues(array_values($interface_items));

				foreach ($interface_items as $itemid => $item) {
					$value = $last_values[$item['itemid']][0]['value'] ?? null;

					foreach ($item_types[$itemid] as [$type, $index]) {
						if ($value === null) {
							continue;
						}

						if ($type === 'status') {
							[$ports[$index]['status'], $ports[$index]['status_class']] = $this->getStatus($value);
						}
						elseif ($type === 'description') {
							$ports[$index]['description'] = $value;
						}
						else {
							$ports[$index][$type] = $this->formatTraffic($value, $item['units']);
						}
					}
				}
			}

			uasort($ports, static fn(array $a, array $b): int => strnatcasecmp($a['label'], $b['label']));
		}

		$this->setResponse(new CControllerResponseData([
			'name' => $this->getInput('name', $this->widget->getDefaultName()),
			'host_name' => $host_name,
			'host_ip' => $host_ip,
			'host_sysdescr' => $host_sysdescr,
			'ports' => array_values($ports),
			'user' => [
				'debug_mode' => $this->getDebugMode()
			]
		]));
	}

	private function getItemPattern(string $key): ?string {
		return preg_match('/^(.*\[.*?)(\d+)(\])$/', $key, $matches)
			? $matches[1].'*'.$matches[3]
			: null;
	}

	private function getItemIndex(string $key): string {
		preg_match('/\[(?:.*?)(\d+)\]$/', $key, $matches);

		return $matches[1];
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

		$formatted = rtrim(rtrim(number_format($number, 2, '.', ''), '0'), '.');

		return $units !== '' ? $formatted.' '.$units : $formatted;
	}
}
