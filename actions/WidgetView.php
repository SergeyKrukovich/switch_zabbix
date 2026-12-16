<?php declare(strict_types = 0);

namespace Modules\SwitchPorts\Actions;

use API;
use CControllerDashboardWidgetView;
use CControllerResponseData;
use Manager;
use Modules\SwitchPorts\Widget;

class WidgetView extends CControllerDashboardWidgetView {

	protected function doAction(): void {
		$hostids = $this->fields_values['override_hostid'] ?? [];
		$hostid = is_array($hostids) ? reset($hostids) : $hostids;
		$ports = [];
		$host_name = '';
		$host_ip = '';
		$host_sysdescr = '';
		$hover_rows = array_values(array_filter($this->fields_values['hover_rows'] ?? [],
			static fn(array $row): bool => ($row['label'] ?? '') !== ''
				&& ($row['itemid'] ?? '') !== ''
		));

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

			$configured_hover_rows = $this->fields_values['hover_rows'] ?? [];

			foreach ($configured_hover_rows as $row) {
				if (($row['itemid'] ?? '') !== '') {
					$selected_itemids[] = $row['itemid'];
				}
			}

			$selected_itemids = array_values(array_unique($selected_itemids));
			$selected_items = $selected_itemids
				? API::Item()->get([
					'output' => ['itemid', 'key_'],
					'itemids' => $selected_itemids,
					'webitems' => true
				])
				: [];
			$hover_rows = array_key_exists('hover_rows', $this->fields_values)
				? $configured_hover_rows
				: null;

			if ($hover_rows === null) {
				$hover_rows = [];
				$visible_metrics = $this->fields_values['visible_metrics']
					?? [Widget::METRIC_IN, Widget::METRIC_OUT, Widget::METRIC_CRC];
				$default_hover_fields = [
					'in_itemids' => [Widget::METRIC_IN, _('In')],
					'out_itemids' => [Widget::METRIC_OUT, _('Out')],
					'crc_itemids' => [Widget::METRIC_CRC, _('CRC')]
				];

				foreach ($default_hover_fields as $field => [$metric, $label]) {
					if (!in_array($metric, $visible_metrics)) {
						continue;
					}

					foreach ($selected_items as $item) {
						if (in_array($item['itemid'], $this->fields_values[$field] ?? [])) {
							$hover_rows[] = ['label' => $label, 'itemid' => $item['itemid']];
						}
					}
				}
			}

			$hover_rows = array_values(array_filter($hover_rows, static fn(array $row): bool =>
				($row['label'] ?? '') !== '' && ($row['itemid'] ?? '') !== ''
			));
			$hover_patterns = [];
			$selected_item_keys = [];

			foreach ($selected_items as $item) {
				$selected_item_keys[$item['itemid']] = $item['key_'];
			}

			foreach ($hover_rows as $row_index => $row) {
				$item_key = $selected_item_keys[$row['itemid']] ?? '';

				if (($pattern = $this->getItemPattern($item_key)) !== null) {
					$hover_patterns[$pattern][] = $row_index;
				}
			}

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

			$label_mode = (int) ($this->fields_values['label_mode'] ?? Widget::LABEL_PORT_NUMBER);
			$label_tag = $this->fields_values['label_tag'] ?? '';
			$item_options = [
				'output' => ['itemid', 'name', 'key_', 'value_type', 'units'],
				'hostids' => [$hostid],
				'webitems' => true
			];

			if ($label_mode === Widget::LABEL_ITEM_TAG && $label_tag !== '') {
				$item_options['selectTags'] = ['tag', 'value'];
			}

			$items = API::Item()->get($item_options);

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

				$matched_hover_rows = $hover_patterns[$pattern] ?? [];

				if (!$matched_types && !$matched_hover_rows) {
					continue;
				}

				if (!isset($ports[$index])) {
					$ports[$index] = [
						'label' => _s('Port %1$s', $index),
						'label_tag' => '',
						'description' => '',
						'status' => _('No data'),
						'status_class' => 'unknown',
						'in' => _('No data'),
						'out' => _('No data'),
						'crc' => _('No data'),
						'hover' => []
					];
				}

				foreach ($matched_types as $type) {
					if ($type === 'description' && $label_mode === Widget::LABEL_ITEM_TAG && $label_tag !== '') {
						foreach ($item['tags'] as $tag) {
							if ($tag['tag'] === $label_tag) {
								$ports[$index]['label_tag'] = $tag['value'];
								break;
							}
						}
					}

					$interface_items[$item['itemid']] = $item;
					$item_types[$item['itemid']][] = [$type, $index, null];
				}

				foreach ($matched_hover_rows as $row_index) {
					$interface_items[$item['itemid']] = $item;
					$item_types[$item['itemid']][] = ['hover', $index, $row_index];
				}
			}

			if ($interface_items) {
				$last_values = Manager::History()->getLastValues(array_values($interface_items));

				foreach ($interface_items as $itemid => $item) {
					$value = $last_values[$item['itemid']][0]['value'] ?? null;

					foreach ($item_types[$itemid] as [$type, $index, $hover_index]) {
						if ($value === null) {
							continue;
						}

						if ($type === 'hover') {
							$ports[$index]['hover'][$hover_index] = $this->formatTraffic($value, $item['units']);
						}
						elseif ($type === 'status') {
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

			uksort($ports, 'strnatcmp');
			$ordinal = 1;

			foreach ($ports as &$port) {
				$port['label'] = $label_mode === Widget::LABEL_ITEM_TAG && $port['label_tag'] !== ''
					? $port['label_tag']
					: _s('Port %1$s', $ordinal);
				$ordinal++;
			}
			unset($port);
		}

		$this->setResponse(new CControllerResponseData([
			'name' => $this->getInput('name', $this->widget->getDefaultName()),
			'host_name' => $host_name,
			'host_ip' => $host_ip,
			'host_sysdescr' => $host_sysdescr,
			'ports' => array_values($ports),
			'hover_rows' => $hover_rows,
			'columns' => (int) ($this->fields_values['columns'] ?? 12),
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
