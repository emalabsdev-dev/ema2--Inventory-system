<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$htmlDir = $root.DIRECTORY_SEPARATOR.'coverage'.DIRECTORY_SEPARATOR.'backend'.DIRECTORY_SEPARATOR.'html';
$clover = $root.DIRECTORY_SEPARATOR.'coverage'.DIRECTORY_SEPARATOR.'backend'.DIRECTORY_SEPARATOR.'clover.xml';

if (! is_dir($htmlDir)) {
    mkdir($htmlDir, 0777, true);
}

$hasCoverageDriver = extension_loaded('xdebug') || extension_loaded('pcov');

if ($hasCoverageDriver) {
    passthru(PHP_BINARY.' artisan test --coverage-html=coverage/backend/html --coverage-clover=coverage/backend/clover.xml --coverage-text', $exitCode);
    exit($exitCode);
}

passthru(PHP_BINARY.' artisan test', $exitCode);

$message = 'No PHP coverage driver is available in this environment. Install Xdebug or PCOV to generate executable line coverage. The CI workflow installs Xdebug and generates the real HTML/Clover reports.';

file_put_contents($htmlDir.DIRECTORY_SEPARATOR.'index.html', '<!doctype html><html><head><meta charset="utf-8"><title>InventoryPro Backend Coverage</title></head><body><h1>InventoryPro Backend Coverage</h1><p>'.htmlspecialchars($message, ENT_QUOTES, 'UTF-8').'</p></body></html>');
file_put_contents($clover, '<?xml version="1.0" encoding="UTF-8"?><coverage generated="'.time().'" clover="4.0"><project timestamp="'.time().'" name="InventoryPro"><metrics files="0" loc="0" ncloc="0" classes="0" methods="0" coveredmethods="0" conditionals="0" coveredconditionals="0" statements="0" coveredstatements="0" elements="0" coveredelements="0"/></project></coverage>');

fwrite(STDERR, $message.PHP_EOL);

exit($exitCode);
