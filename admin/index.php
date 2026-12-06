<?php
/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.

 This program is distributed in the hope that it will be useful,
 but WITHOUT ANY WARRANTY; without even the implied warranty of
 MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
*/

/**
 * wgLinks module for xoops
 *
 * @copyright      module for xoops
 * @license        GPL 2.0 or later
 * @package        wglinks
 * @author         XOOPS on Wedega - Email:<webmaster@wedega.com> - Website:<https://xoops.wedega.com>
 */

use Xoops\ModuleTools\Common;

include_once __DIR__ . '/header.php';
// Count elements
$countCategories = $categoryHandler->getCount();
$countLinks = $linkHandler->getCount();
// Template Index
$templateMain = 'wglinks_admin_index.tpl';
// InfoBox Statistics
$adminObject->addInfoBox(\_AM_WGLINKS_STATISTICS);
// Info elements
$adminObject->addInfoBoxLine(\sprintf('<label>' . \_AM_WGLINKS_THEREARE_CATS . '</label>', $countCategories));
$adminObject->addInfoBoxLine(\sprintf('<label>' . \_AM_WGLINKS_THEREARE_LINKS . '</label>', $countLinks));

// Upload Folders
$folder = [];
$configurator = new Common\Configurator($helper->path());
if ($configurator->uploadFolders) {
    foreach (\array_keys($configurator->uploadFolders) as $i) {
        $folder[] = $configurator->uploadFolders[$i];
    }
}
// Uploads Folders Created
$curlCheck = '<span style="color : red;"><img src="http://localhost/Xoops27Test/htdocs/Frameworks/moduleclasses/icons/16/0.png">'
    . \_AM_WGLINKS_CURL_DONOTEXIST_1 . ' ' . _AM_WGLINKS_CURL_DONOTEXIST_2 .'</span>';
if (function_exists('curl_init')) {
    $curlCheck = '<span style="color : green;"><img src="http://localhost/Xoops27Test/htdocs/Frameworks/moduleclasses/icons/16/1.png">' . \_AM_WGLINKS_CURL_EXIST . '</span>';
}
$adminObject->addConfigBoxLine($curlCheck);

foreach (\array_keys($folder) as $i) {
    $adminObject->addConfigBoxLine($folder[$i], 'folder');
    $adminObject->addConfigBoxLine([$folder[$i], '777'], 'chmod');
}
$GLOBALS['xoopsTpl']->assign('navigation', $adminObject->renderNavigation('index.php'));
//------------- Test Data ----------------------------
if ($helper->getConfig('displaySampleButton')) {
    \xoops_loadLanguage('admin/modulesadmin', 'system');
    require \dirname(__DIR__) . '/testdata/index.php';

    $adminObject->addItemButton(\constant('_CO_WGLINKS_ADD_SAMPLEDATA'), '__DIR__ . /../../testdata/index.php?op=load');
    $adminObject->addItemButton(\constant('_CO_WGLINKS_SAVE_SAMPLEDATA'), '__DIR__ . /../../testdata/index.php?op=save');
    //    $adminObject->addItemButton(\constant('_CO_WGLINKS_EXPORT_SCHEMA'), '__DIR__ . /../../testdata/index.php?op=exportschema', 'add');
    $GLOBALS['xoopsTpl']->assign('buttons', $adminObject->renderButton('left', ''));
}
//------------- End Test Data ----------------------------

$GLOBALS['xoopsTpl']->assign('index', $adminObject->renderIndex());
include_once __DIR__ . '/footer.php';
