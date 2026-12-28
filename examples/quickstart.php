<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use \ElifeSDK\Api\SubjectsApi;
use \SDKRuntime\Connector;

$connector = new Connector(SubjectsApi::SERVERS[0]['url'], http_errors: true);

$subjects = SubjectsApi::get(connector: $connector);
echo $subjects->total, " subjects\n";
foreach ($subjects->items as $subject) {
    echo $subject->name, "\n";
}
