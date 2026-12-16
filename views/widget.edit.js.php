<?php declare(strict_types = 0);
?>

class SwitchPorts_CWidgetFieldHoverRows extends CWidgetField {

	#table;
	#item_picker;
	#max_rows;

	constructor({name, form_name, value, item_picker_id, max_rows}) {
		super({name, form_name});

		this.#table = document.getElementById(`${name}-table`);
		this.#item_picker = document.getElementById(item_picker_id);
		this.#max_rows = max_rows;

		jQuery(this.#table)
			.dynamicRows({
				template: `#${name}-row-tmpl`,
				allow_empty: true,
				rows: value
			})
			.on('afteradd.dynamicRows, afterremove.dynamicRows, tableupdate.dynamicRows', () => {
				this.#update();
				this.dispatchUpdateEvent();
			});

		this.#table.addEventListener('input', () => this.dispatchUpdateEvent());
		this.#table.addEventListener('change', () => this.dispatchUpdateEvent());
		jQuery(this.#item_picker).on('change', () => {
			this.#updateItemOptions();
			this.dispatchUpdateEvent();
		});

		this.#update();
	}

	getExtraFields() {
		const rows = Array.from(this.#table.querySelectorAll('.form_row')).map(row => ({
			label: row.querySelector('input[name$="[label]"]').value,
			itemid: row.querySelector('select[name$="[itemid]"]').value
		}));

		return {[this.getName()]: rows};
	}

	#update() {
		const rows = this.#table.querySelectorAll('.form_row');

		rows.forEach((row, index) => {
			for (const field of row.querySelectorAll(`[name^="${this.getName()}["]`)) {
				field.name = field.name.replace(/\[\d+]/g, `[${index}]`);
			}
		});

		this.#table.querySelector('.element-table-add').disabled = rows.length >= this.#max_rows;
		this.#updateItemOptions();
	}

	#updateItemOptions() {
		const items = jQuery(this.#item_picker).multiSelect('getData').map(item => ({
			id: item.id,
			name: `${item.prefix}${item.name}`
		}));

		for (const select of this.#table.querySelectorAll('select[name$="[itemid]"]')) {
			const selected_item = select.value;
			select.replaceChildren(new Option(select.options[0].textContent, ''));

			for (const item of items) {
				select.add(new Option(item.name, item.id));
			}

			select.value = items.some(item => item.id == selected_item) ? selected_item : '';
		}
	}
}
