<?
use Bitrix\Main\Loader,
	Bitrix\Main\ModuleManager;

global $arTheme, $APPLICATION;

$APPLICATION->AddViewContent('right_block_class', 'catalog_page ');
$APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/animation/animate.min.css');
$APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH.'/js/jquery.history.js');

// cart
$bOrderViewBasket = (trim($arTheme['ORDER_VIEW']['VALUE']) === 'Y');

if($arSection){
	$arInherite = TSolution::getSectionInheritedUF(array(
		'sectionId' => $arSection['ID'],
		'iblockId' => $arSection['IBLOCK_ID'],
		'select' => array(
			'UF_ELEMENT_DETAIL',
			'UF_OFFERS_TYPE',
			'UF_GALLERY_SIZE',
			'UF_PICTURE_RATIO',
		),
		'filter' => array(
			'GLOBAL_ACTIVE' => 'Y', 
		),
		'enums' => array(
			'UF_ELEMENT_DETAIL',
			'UF_OFFERS_TYPE',
			'UF_GALLERY_SIZE',
			'UF_PICTURE_RATIO',
		),
	));
}

TSolution::CheckComponentTemplatePageBlocksParams($arParams, __DIR__);

$arParams['OID'] = 0;
if ($oidParam = TSolution::GetFrontParametrValue('CATALOG_OID')) {
	$context=\Bitrix\Main\Context::getCurrent();
	$request=$context->getRequest();
	if ($oid = $request->getQuery($oidParam)) {
		$arParams['OID'] = $oid;
	}
}

$sViewElementTemplate = TSolution\Functions::getValueWithSection([
	'CODE' => 'CATALOG_PAGE_DETAIL',
	'SECTION_VALUE' => $arInherite['UF_ELEMENT_DETAIL'],
	'CUSTOM_VALUE' => ($arParams['ELEMENT_TYPE_VIEW'] === 'FROM_MODULE' ? $arTheme['CATALOG_PAGE_DETAIL']['VALUE'] : $arParams['ELEMENT_TYPE_VIEW']),
]);
$typeSKU = TSolution\Functions::getValueWithSection([
	'CODE' => 'CATALOG_PAGE_DETAIL_SKU',
	'SECTION_VALUE' => $arInherite['UF_OFFERS_TYPE']
]);
$gallerySize = TSolution\Functions::getValueWithSection([
	'CODE' => 'CATALOG_PAGE_DETAIL_GALLERY_SIZE',
	'SECTION_VALUE' => $arInherite['UF_GALLERY_SIZE']
]);
$pictureRatioTmp = TSolution\Functions::getValueWithSection([
	'CODE' => 'CATALOG_PAGE_DETAIL_PICTURE_RATIO',
	'SECTION_VALUE' => $arInherite['UF_PICTURE_RATIO']
]);

$pictureRatio = $pictureRatioTmp ? $pictureRatioTmp : TSolution::GetFrontParametrValue('ELEMENTS_IMG_TYPE');

// is need left block or sticky panel?
$APPLICATION->SetPageProperty('MENU', 'N');
$bWithStickyBlock = false;
if((strpos($sViewElementTemplate, 'element_1') !== false) || (strpos($sViewElementTemplate, 'element_5') !== false)){
	$bShowLeftBlock = false;
	$bWithStickyBlock = true;
} else {
	$bShowLeftBlock = $arTheme['LEFT_BLOCK_CATALOG_DETAIL']['VALUE'] === 'Y';	
}
$bShowLeftBlock &= !defined('ERROR_404');
?>
<div class="main-wrapper flexbox flexbox--direction-row <?= $bShowLeftBlock || $bWithStickyBlock ? '' : 'catalog-maxwidth'?> <?=$pictureRatio !== "normal" ? "ratio--".$pictureRatio : ""?>">
	<div class="section-content-wrapper flex-1 <?=($bShowLeftBlock ? 'with-leftblock' : '')?>">
		<?TSolution::AddMeta(
			array(
				'og:description' => $arElement['PREVIEW_TEXT'],
				'og:image' => (($arElement['PREVIEW_PICTURE'] || $arElement['DETAIL_PICTURE']) ? CFile::GetPath(($arElement['PREVIEW_PICTURE'] ? $arElement['PREVIEW_PICTURE'] : $arElement['DETAIL_PICTURE'])) : false),
			)
		);?>

		<?if($arParams['AJAX_MODE'] == 'Y' && strpos($_SERVER['REQUEST_URI'], 'bxajaxid') !== false):?>
			<script type="text/javascript">
				setStatusButton();
			</script>
		<?endif;?>

		<div class="product-container detail <?=$sViewElementTemplate;?> clearfix" itemscope itemtype="http://schema.org/Product">
			<?// share top?>
			<?if($arParams['USE_SHARE'] === 'Y' && $arElement):?>
				<?$this->SetViewTarget('cowl_buttons');?>
				<?TSolution\Functions::showShareBlock(
					array(
						'CLASS' => 'top',
					)
				);?>
				<?$this->EndViewTarget();?>
			<?endif;?>

			<?@include_once('page_blocks/'.$sViewElementTemplate.'.php');?>

			<?
			/*set title for current offer */
			if (
				isset($GLOBALS['currentOffer'])
				&& $arTheme['CHANGE_TITLE_ITEM_DETAIL']['VALUE'] === 'Y'
			) {
				$APPLICATION->SetTitle($GLOBALS['currentOffer']['PAGE_TITLE']);
				$APPLICATION->SetPageProperty('title', $GLOBALS['currentOffer']['META_TITLE']);
			}
			?>
		</div>

        <?
        // Получаем ID основной категории товара (если несколько, берем первую)
        $sectionId = !empty($arResult['IBLOCK_SECTION_ID']) ? $arResult['IBLOCK_SECTION_ID'] : 0;

        // Если нет прямой категории, получаем из свойств или переменных (для Aspro)
        if (!$sectionId && isset($arResult['VARIABLES']['SECTION_ID'])) {
        $sectionId = $arResult['VARIABLES']['SECTION_ID'];
        }
        if (!$sectionId) {
        // Fallback: используем CIBlockFindTools для символьного кода
        if (isset($arResult['VARIABLES']['SECTION_CODE']) && $arParams['IBLOCK_ID']) {
        $sectionId = CIBlockFindTools::GetSectionID(
        $arResult['VARIABLES']['SECTION_ID'],
        $arResult['VARIABLES']['SECTION_CODE'],
        ['IBLOCK_ID' => $arParams['IBLOCK_ID']]
        );
        }
        } ?>

        <div class="dr-block">
            <h2 class="dr-block-h">Другие товары этой категории</h2>

            <div class="dr-block-els">
                <?if ($sectionId > 0):?>
                    <?$GLOBALS['arrFilterSameCat'] = [
                        'IBLOCK_ID' => $arParams['IBLOCK_ID'],
                        '=IBLOCK_SECTION_ID' => $sectionId,  // Только товары из той же категории
                        '!ID' => $arResult['ID'],  // Исключаем текущий товар
                        'ACTIVE' => 'Y',
                        'CATALOG_AVAILABLE' => 'Y'  // Доступные товары
                    ];?>

                    <?$arParams['PAGE_ELEMENT_COUNT'] = 10;
                    $GLOBALS['arrFilterRelated'] = array('IBLOCK_ID' => $arParams['IBLOCK_ID'], 'SECTION_ID' => $intCurrentSectionID);?>

                    <?$APPLICATION->IncludeComponent(
                        'bitrix:catalog.section',
                        'catalog_table',
                        Array(
                            "CACHE_TYPE"	=>	$arParams["CACHE_TYPE"],
                            "CACHE_TIME"	=>	$arParams["CACHE_TIME"],
                            "CACHE_FILTER"	=>	$arParams["CACHE_FILTER"],
                            "CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
                            "DETAIL_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["element"],
                            "FILTER_NAME" => $arParams["FILTER_NAME"],
                            "HIT_PROP" => "HIT",
                            "IBLOCK_TYPE"	=>	$arParams["IBLOCK_TYPE"],
                            "IBLOCK_ID"	=>	$arParams["IBLOCK_ID"],
                            "ASK_FORM_ID" => trim($arParams["ASK_FORM_ID"]),
                            "DISPLAY_COMPARE"	=>	TSolution::GetFrontParametrValue('CATALOG_COMPARE'),

                            "SKU_IBLOCK_ID"	=>	$arParams["SKU_IBLOCK_ID"],
                            "SKU_TREE_PROPS"	=>	$arParams["SKU_TREE_PROPS"],
                            "SKU_PROPERTY_CODE"	=>	$arParams["SKU_PROPERTY_CODE"],
                            "SKU_SORT_FIELD" => $arParams["SKU_SORT_FIELD"],
                            "SKU_SORT_ORDER" => $arParams["SKU_SORT_ORDER"],
                            "SKU_SORT_FIELD2" => $arParams["SKU_SORT_FIELD2"],
                            "SKU_SORT_ORDER2" =>$arParams["SKU_SORT_ORDER2"],

                            "PAGE_ELEMENT_COUNT" => $arParams['PAGE_ELEMENT_COUNT'],
                            "TO_ORDER_TEXT" =>  $arParams["TO_ORDER_TEXT"],
                            "PROPERTY_CODE"	=>	$arParams["LIST_PROPERTY_CODE"],
                            "ELEMENT_SORT_FIELD" => $arAvailableSort[$sort]["SORT"],
                            "ELEMENT_SORT_ORDER" => strtoupper($order),
                            "ELEMENT_SORT_FIELD2" => $arParams["ELEMENT_SORT_FIELD2"],
                            "ELEMENT_SORT_ORDER2" =>$arParams["ELEMENT_SORT_ORDER2"],
                            "SECTION_ID" => $sectionId,
                            "SECTION_CODE" => $arResult["VARIABLES"]["SECTION_CODE"],
                            "FIELD_CODE" => $arParams["LIST_FIELD_CODE"],
                            "ELEMENTS_TABLE_TYPE_VIEW" => "FROM_MODULE",
                            "SHOW_SECTION" => "Y",
                            //"COUNT_IN_LINE" => 3,
                            //"LINE_ELEMENT_COUNT" => 3,
                            "SHOW_DISCOUNT_TIME" => "Y",
                            "SHOW_OLD_PRICE" => "Y",
                            "SHOW_PREVIEW_TEXT" => "N",
                            "SHOW_DISCOUNT_PRICE" => "Y",
                            "SHOW_GALLERY" => $arParams["SHOW_GALLERY"],
                            "ADD_PICT_PROP" => $arParams['ADD_PICT_PROP'],
                            "MAX_GALLERY_ITEMS" => $arParams["MAX_GALLERY_ITEMS"],
                            "DISPLAY_TOP_PAGER"	=>	'N',
                            "DISPLAY_BOTTOM_PAGER"	=>	'N',
                            "PAGER_TITLE"	=>	$arParams["PAGER_TITLE"],
                            "PAGER_TEMPLATE"	=>	$arParams["PAGER_TEMPLATE"],
                            "PAGER_SHOW_ALWAYS"	=>	'N',
                            "PAGER_DESC_NUMBERING"	=>	$arParams["PAGER_DESC_NUMBERING"],
                            "PAGER_DESC_NUMBERING_CACHE_TIME"	=>	$arParams["PAGER_DESC_NUMBERING_CACHE_TIME"],
                            "PAGER_SHOW_ALL" => $arParams["PAGER_SHOW_ALL"],
                            "INCLUDE_SUBSECTIONS" => 'N',
                            "SHOW_ALL_WO_SECTION" => "Y",
                            "SECTION_COUNT_ELEMENTS" => $arParams['SECTION_COUNT_ELEMENTS'],
                            "IS_CATALOG_PAGE" => ($arParams['INCLUDE_SUBSECTIONS'] == 'N' ? '' : 'Y'),
                            "META_KEYWORDS" => $arParams["LIST_META_KEYWORDS"],
                            "META_DESCRIPTION" => $arParams["LIST_META_DESCRIPTION"],
                            "BROWSER_TITLE" => $arParams["LIST_BROWSER_TITLE"],
                            "ADD_SECTIONS_CHAIN" => ($iSectionsCount && $arParams['INCLUDE_SUBSECTIONS'] == "N") ? 'N' : $arParams["ADD_SECTIONS_CHAIN"],
                            "MOBILE_SCROLLED" => $bMobileItemsCompact,
                            "MOBILE_ONE_ROW" => $bMobileOneRow,
                            "ITEMS_OFFSET" => 'Y',
                            "SHOW_ONE_CLINK_BUY" => $arParams["SHOW_ONE_CLINK_BUY"],
                            "GRID_GAP" => "20",
                            "AJAX_REQUEST" => $isAjax,
                            "SHOW_ONE_CLICK_BUY" => TSolution::GetFrontParametrValue('SHOW_ONE_CLICK_BUY'),
                            "USE_FAST_VIEW_PAGE_DETAIL" => TSolution::GetFrontParametrValue('USE_FAST_VIEW_PAGE_DETAIL'),
                            "EXPRESSION_FOR_FAST_VIEW" => TSolution::GetFrontParametrValue('EXPRESSION_FOR_FAST_VIEW'),
                            "ORDER_VIEW" => TSolution::GetFrontParametrValue('ORDER_VIEW') == 'Y',
                            "CHANGE_TITLE_ITEM_LIST" => TSolution::GetFrontParametrValue('CHANGE_TITLE_ITEM_LIST'),
                            "REPLACE_NOIMAGE_WITH_SECTION_PICTURE" => TSolution::GetFrontParametrValue('REPLACE_NOIMAGE_WITH_SECTION_PICTURE') === 'Y',
                            'CURRENT_BASE_PAGE' => TSolution\CacheableUrl::get(),
                            'PAGER_BASE_LINK' => TSolution\CacheableUrl::get(),
                            'PAGER_BASE_LINK_ENABLE' => 'Y',
                        ),
	                    $component, array('HIDE_ICONS' => $isAjax)
                    );?>
                <?endif;?>

            </div>
        </div>


		<div class="bottom-links-block 1111">
			<?// back url?>
			<?TSolution\Functions::showBackUrl(
				array(
					'URL' => ((isset($arSection) && $arSection) ? $arSection['SECTION_PAGE_URL'] : $arResult['FOLDER'].$arResult['URL_TEMPLATES']['news']),
					'TEXT' => ($arParams['T_PREV_LINK'] ? $arParams['T_PREV_LINK'] : GetMessage('BACK_LINK')),
				)
			);?>

			<?// share bottom?>
			<?if($arParams['USE_SHARE'] === 'Y' && $arElement):?>
				<?TSolution\Functions::showShareBlock(
					array(
						'CLASS' => 'bottom',
					)
				);?>
			<?endif;?>
		</div>
	</div>
	<?if($bShowLeftBlock):?>
		<?TSolution::ShowPageType('left_block');?>
	<?endif;?>
</div>