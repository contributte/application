<?php declare(strict_types = 1);

use Contributte\Application\Response\Fly\Buffer\ProcessBuffer;
use Contributte\Tester\Toolkit;
use Tester\Assert;

require_once __DIR__ . '/../../../../bootstrap.php';

Toolkit::test(function (): void {
	$b = new ProcessBuffer('echo hello');
	$data = $b->read(128);

	Assert::equal('hello', trim($data));
});
