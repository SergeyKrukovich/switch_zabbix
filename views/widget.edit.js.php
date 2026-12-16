<?php

?>

window.widget_switch_ports_form = new class {
	init() {
		const form = document.getElementById('widget-dialogue-form');

		form.addEventListener('change', event => {
			if (event.target.name === 'item_source_hostid') {
				ZABBIX.Dashboard.reloadWidgetProperties();
			}
		});
	}
};
