<?php

?>

window.widget_switch_ports_form = new class {
	init() {
		this._form = document.getElementById('widget-dialogue-form');
		this._columns = this._form.querySelector('#columns');
		this._label_mode = this._form.querySelector('#label_mode');
		this._label_tag = this._form.querySelector('#label_tag');
		this._preview_grid = this._form.querySelector('.switch-port-preview-grid');
		this._description_items = this._form.querySelector('#description_itemids');

		this._form.addEventListener('change', event => {
			if (event.target === this._label_mode) {
				this._label_tag.closest('.form-field').style.display =
					this._label_mode.value == 1 ? '' : 'none';
			}

			this.updatePreview();
		});

		let reload_timer = null;
		new MutationObserver(() => {
			clearTimeout(reload_timer);
			reload_timer = setTimeout(() => ZABBIX.Dashboard.reloadWidgetProperties(), 100);
		}).observe(this._description_items, {childList: true, subtree: true});

		this._label_tag.closest('.form-field').style.display =
			this._label_mode.value == 1 ? '' : 'none';
		this.updatePreview();
	}

	updatePreview() {
		const columns = Math.max(1, Math.min(12, Number.parseInt(this._columns.value, 10) || 12));
		this._preview_grid.style.setProperty('--switch-port-preview-columns', columns);
		this._preview_grid.querySelectorAll('.switch-port-preview-card').forEach((port, index) => {
			port.hidden = index >= columns;
		});

		const enabled_metrics = new Set(
			Array.from(this._form.querySelectorAll('[name="visible_metrics[]"]:checked'))
				.map(checkbox => Number.parseInt(checkbox.value, 10))
		);
		const metric_rows = [
			['in', 1, 'In', '125 Mbps'],
			['out', 2, 'Out', '80 Mbps'],
			['crc', 3, 'CRC', '0']
		];

		for (const [metric, id, label, value] of metric_rows) {
			for (const row of this._preview_grid.querySelectorAll(`.preview-${metric}`)) {
				row.remove();
			}

			if (enabled_metrics.has(id)) {
				for (const details of this._preview_grid.querySelectorAll('.switch-port-preview-details')) {
					const row = document.createElement('div');
					row.className = `switch-port-traffic-row preview-${metric}`;
					row.append(document.createTextNode(label), document.createTextNode(value));
					details.append(row);
				}
			}
		}

		if (this._label_mode.value == 1 && this._label_tag.value !== '') {
			this._preview_grid.querySelectorAll('.switch-port-label').forEach((label, index) => {
				label.textContent = `Tag value ${index + 1}`;
			});
		}
		else {
			this._preview_grid.querySelectorAll('.switch-port-label').forEach((label, index) => {
				label.textContent = `Port ${index + 1}`;
			});
		}
	}
};
