<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
    die(); ?>

<?php
$asset = \Bitrix\Main\Page\Asset::getInstance();
$asset->addJs($this->GetComponent()->GetPath() . "/templates/.default/dist/bundle.js");
$asset->addCss($this->GetComponent()->GetPath() . "/templates/.default/dist/main.css");
?>
<div id="root"></div>