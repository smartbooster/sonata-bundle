<?php

use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/config',
        __DIR__ . '/public',
        __DIR__ . '/src',
        __DIR__ . '/tests',
    ])
    ->withSkip([
        __DIR__ . '/config/bundles.php',
    ])
    ->withPhpSets()
//    ->withPreparedSets(
//        deadCode: true,
//        codeQuality: true,
//        typeDeclarations: true,
//        typeDeclarationDocblocks: true,
//        privatization: true,
//        instanceOf: true,
//        earlyReturn: true,
//        phpunitNarrowAsserts: true,
//        phpunitMockToStub: true,
//        doctrineCodeQuality: true,
//        symfonyCodeQuality: true,
//        symfonyConfigs: true,
//    )
//    ->withComposerBased(
//        doctrine: true,
//        phpunit: true,
//        symfony: true,
//    )
    ->withImportNames(
        importShortClasses: false,
    )
    ->withCache(
        cacheDirectory: 'var/cache/rector',
    );
