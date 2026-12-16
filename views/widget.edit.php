<?php declare(strict_types = 0);

/**
 * @var CView $this
 * @var array $data
 */

class CWidgetFieldItemReferenceView extends CWidgetFieldMultiSelectItemView {

	protected function getPopupParameters(): array {
		$parameters = parent::getPopupParameters();
		unset($parameters['hide_host_filter']);

		return $parameters;
	}
}

$get_item_field = static function(string $field_name) use ($data): CWidgetFieldItemReferenceView {
	$field = new CWidgetFieldItemReferenceView($data['fields'][$field_name]);

	return $field
		->setPopupParameter('hostid', '')
		->setPopupParameter('real_hosts', true)
		->setPopupParameter('resolve_macros', true);
};

$preview_ports = [];
$preview_statuses = [
	[_('Up'), 'up'],
	[_('Down'), 'down'],
	[_('Dormant'), 'warning']
];

for ($port = 1; $port <= 12; $port++) {
	[$status, $status_class] = $preview_statuses[($port - 1) % count($preview_statuses)];
	$preview_ports[] = switchPortsMakePreviewPort(_s('Port %1$s', $port), $status, $status_class);
}

$form = (new CWidgetFormView($data))
	->addField(new CWidgetFieldMultiSelectOverrideHostView($data['fields']['override_hostid']))
	->addField($get_item_field('description_itemids'))
	->addField(new CWidgetFieldSelectView($data['fields']['label_mode']))
	->addField(new CWidgetFieldSelectView($data['fields']['label_tag']))
	->addField($get_item_field('status_itemids'))
	->addField($get_item_field('in_itemids'))
	->addField($get_item_field('out_itemids'))
	->addField($get_item_field('crc_itemids'))
	->addField(new CWidgetFieldCheckBoxListView($data['fields']['visible_metrics']))
	->addField(new CWidgetFieldIntegerBoxView($data['fields']['columns']))
	->addItem(
		(new CDiv([
			(new CDiv(_('Preview')))->addClass('switch-port-preview-title'),
			(new CDiv([
				(new CDiv('Router · 192.0.2.1'))->addClass('switch-host-identity'),
				(new CDiv($preview_ports))->addClass('switch-port-preview-grid')
					->addStyle('--switch-port-preview-columns: 12;')
			]))->addClass('switch-port-preview-surface')
		]))->addClass('switch-port-preview')
	)
	->includeJsFile('widget.edit.js.php')
	->addJavaScript('window.widget_switch_ports_form.init();')
	->show();

function switchPortsMakePreviewPort(string $label, string $status, string $status_class): CDiv {
	return (new CDiv([
		(new CDiv([
			(new CDiv([
				(new CDiv())->addClass('switch-port-icon-contacts'),
				(new CDiv())->addClass('switch-port-icon-jack')
			]))->addClass('switch-port-icon switch-port-icon-'.$status_class),
			(new CDiv([
				(new CDiv($label))->addClass('switch-port-label'),
				(new CDiv($status))->addClass('switch-port-status switch-port-status-'.$status_class)
			]))->addClass('switch-port-heading')
		]))->addClass('switch-port-title'),
		(new CDiv([
			(new CDiv([new CSpan(_('In')), new CSpan('125 Mbps')]))
				->addClass('switch-port-traffic-row preview-in'),
			(new CDiv([new CSpan(_('Out')), new CSpan('80 Mbps')]))
				->addClass('switch-port-traffic-row preview-out'),
			(new CDiv([new CSpan(_('CRC')), new CSpan('0')]))
				->addClass('switch-port-traffic-row preview-crc')
		]))->addClass('switch-port-preview-details')
	]))->addClass('switch-port switch-port-preview-card');
}
