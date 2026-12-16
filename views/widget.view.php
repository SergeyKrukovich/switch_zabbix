<?php declare(strict_types = 0);

/**
 * @var CView $this
 * @var array $data
 */

$view = new CWidgetView($data);
$grid = (new CDiv())->addClass('switch-ports-grid');

if (!$data['ports']) {
	$grid->addItem((new CDiv(_('No interface items found')))->addClass('switch-port-empty'));
}
else {
	foreach ($data['ports'] as $port) {
		$icon = (new CDiv([
			(new CDiv())->addClass('switch-port-icon-contacts'),
			(new CDiv())->addClass('switch-port-icon-jack'),
			(new CDiv())->addClass('switch-port-icon-led')
		]))
			->addClass('switch-port-icon switch-port-icon-'.$port['status_class'])
			->setAttribute('aria-hidden', 'true');

		$grid->addItem(
			(new CDiv([
				(new CDiv([
					$icon,
					(new CDiv([
						(new CDiv($port['label']))->addClass('switch-port-label'),
						(new CDiv($port['status']))
							->addClass('switch-port-status switch-port-status-'.$port['status_class'])
					]))->addClass('switch-port-heading')
				]))->addClass('switch-port-title'),
				(new CDiv([
					(new CDiv([new CSpan(_('In')), new CSpan($port['in'])]))->addClass('switch-port-traffic-row'),
					(new CDiv([new CSpan(_('Out')), new CSpan($port['out'])]))->addClass('switch-port-traffic-row')
				]))->addClass('switch-port-traffic')
			]))->addClass('switch-port')
		);
	}
}

$view->addItem($grid)->show();
