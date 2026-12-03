<?php

declare(strict_types=1);

use Symplify\EasyCodingStandard\Config\ECSConfig;
use Zing\CodingStandard\Set\ECSSetList;

return ECSConfig::configure()
    ->withSets([ECSSetList::PHP_82, ECSSetList::CUSTOM])
    ->withParallel()
    ->withSkip([
        \PhpCsFixer\Fixer\FunctionNotation\StaticLambdaFixer::class => [__DIR__ . '/src/SmsServiceProvider.php'],
    ])
    ->withPaths(
        [__DIR__ . '/config', __DIR__ . '/src', __DIR__ . '/tests', __DIR__ . '/ecs.php', __DIR__ . '/rector.php']
    );
