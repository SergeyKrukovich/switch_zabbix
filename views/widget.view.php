<?php declare(strict_types = 0);

/**
 * @var CView $this
 * @var array $data
 */

$view = new CWidgetView($data);
$grid = (new CDiv())->addClass('switch-ports-grid');
$host_identity = $data['host_name'];

if ($data['host_ip'] !== '') {
	$host_identity .= ' ('.$data['host_ip'].')';
}

if ($host_identity !== '') {
	$view->addItem((new CDiv($host_identity))->addClass('switch-host-identity'));
}

if ($data['host_sysdescr'] !== '') {
	$view->addItem(
		(new CDiv([
			(new CSpan('sysDescr.0:'))->addClass('switch-host-sysdescr-key'),
			new CSpan($data['host_sysdescr'])
		]))->addClass('switch-host-sysdescr')
	);
}

if (!$data['ports']) {
	$grid->addItem((new CDiv(_('No interface items found')))->addClass('switch-port-empty'));
}
else {
	foreach ($data['ports'] as $port) {
		$heading = (new CDiv())
			->addItem((new CDiv($port['label']))->addClass('switch-port-label'));

		if ($port['description'] !== '') {
			$heading->addItem((new CDiv($port['description']))->addClass('switch-port-description'));
		}

		$heading->addItem(
			(new CDiv($port['status']))
				->addClass('switch-port-status switch-port-status-'.$port['status_class'])
		);

		$icon = (new CDiv([
			(new CDiv())->addClass('switch-port-icon-contacts'),
			(new CDiv())->addClass('switch-port-icon-jack')
		]))
			->addClass('switch-port-icon switch-port-icon-'.$port['status_class'])
			->setAttribute('aria-hidden', 'true');

		$grid->addItem(
			(new CDiv([
				(new CDiv([
					$icon,
					$heading->addClass('switch-port-heading')
				]))->addClass('switch-port-title'),
				(new CDiv([
					(new CDiv([new CSpan(_('In')), new CSpan($port['in'])]))->addClass('switch-port-traffic-row'),
					(new CDiv([new CSpan(_('Out')), new CSpan($port['out'])]))->addClass('switch-port-traffic-row'),
					(new CDiv([new CSpan(_('CRC')), new CSpan($port['crc'])]))->addClass('switch-port-traffic-row')
				]))->addClass('switch-port-details')
			]))
				->addClass('switch-port')
				->setAttribute('tabindex', '0')
		);
	}
}

$view->addItem($grid)->show();
