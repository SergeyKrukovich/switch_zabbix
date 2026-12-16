<?php declare(strict_types = 0);

namespace Modules\SwitchPorts\Includes;

use CButtonLink,
	CCol,
	CRow,
	CSelect,
	CTable,
	CTemplateTag,
	CTextBox,
	CWidgetFieldView;

class CWidgetFieldHoverRowsView extends CWidgetFieldView {

	private array $items;
	private string $item_picker_id;

	public function __construct(CWidgetFieldHoverRows $field, array $items, string $item_picker_id) {
		$this->field = $field;
		$this->items = $items;
		$this->item_picker_id = $item_picker_id;
	}

	public function getView(): CTable {
		$table = (new CTable())
			->setId($this->field->getName().'-table')
			->addClass(ZBX_STYLE_TABLE_INITIAL_WIDTH)
			->setHeader([_('Label'), _('Data item'), '']);

		foreach ($this->field->getValue() as $index => $row) {
			$table->addItem($this->getRow($index, $row['label'], $row['itemid']));
		}

		return $table->setFooter(new CRow(
			(new CCol(
				(new CButtonLink(_('Add')))
					->addClass('element-table-add')
			))->setColSpan(3)
		));
	}

	public function getJavaScript(): string {
		return '
			CWidgetForm.addField(
				new SwitchPorts_CWidgetFieldHoverRows('.json_encode([
					'name' => $this->field->getName(),
					'form_name' => $this->form_name,
					'value' => $this->field->getValue(),
					'item_picker_id' => $this->item_picker_id,
					'max_rows' => CWidgetFieldHoverRows::MAX_ROWS
				], JSON_THROW_ON_ERROR).')
			);
		';
	}

	public function getTemplates(): array {
		return [
			new CTemplateTag($this->field->getName().'-row-tmpl', $this->getRow('#{rowNum}', '#{label}', '#{itemid}'))
		];
	}

	private function getRow($index, string $label, string $itemid): CRow {
		return new CRow([
			(new CCol(
				(new CTextBox($this->field->getName().'['.$index.'][label]', $label))
					->setAttribute('placeholder', _('Label'))
			))->addClass('switch-port-hover-label'),
			(new CCol(
				(new CSelect($this->field->getName().'['.$index.'][itemid]'))
					->addOptions(CSelect::createOptionsFromArray(['' => _('Select item')] + $this->items))
					->setValue($itemid)
			))->addClass('switch-port-hover-item-key'),
			(new CCol(
				(new CButtonLink(_('Remove')))->addClass('element-table-remove')
			))->addClass('switch-port-hover-remove')
		])->addClass('form_row');
	}
}
