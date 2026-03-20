<?php

use TYPO3\CMS\Frontend\Typolink\LinkFactory;

// TYPO3 12
$GLOBALS['TYPO3_CONF_VARS']['SYS']['Objects'][LinkFactory::class] = [
    'className' => \Npostnik\NorefererExceptions\Frontend\Typolink\LinkFactory::class
];
