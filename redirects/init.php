<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$oldUrl = $_SERVER['REQUEST_URI'];

// Кэш редиректов
$cacheId = 'redirect_map_' . md5($oldUrl);
$cache = Bitrix\Main\Data\Cache::createInstance();

if ($cache->initCache(3600, $cacheId)) {
    $map = $cache->VarRetrieve();
} else if ($cache->startDataCache()) {
    // Загрузить из БД или массива ТЗ
    $map = [
        '/catalog/product/12345/' => '/catalog/brend/nazvanie-tovara/',
        '/catalog/product/123455/' => '/catalog/brend/nazvanie-tovara-2/',
        // ...
    ];
    $cache->EndDataCache($map);
}

if (isset($map[$oldUrl])) {
    LocalRedirect($map[$oldUrl], true, 301);
}