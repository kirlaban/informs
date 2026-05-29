<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
	die();
$this->setFrameMode(true);

global $arTheme;
use \Bitrix\Main\Localization\Loc; ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<?
$bOrderViewBasket = $arParams['ORDER_VIEW'];
$basketURL = isset($arTheme['BASKET_PAGE_URL']) && strlen(trim($arTheme['BASKET_PAGE_URL']['VALUE'])) ? $arTheme['BASKET_PAGE_URL']['VALUE'] : SITE_DIR . 'cart/';
$dataItem = $bOrderViewBasket ? TSolution::getDataItem($arResult) : false;
$bOrderButton = $arResult['PROPERTIES']['FORM_ORDER']['VALUE_XML_ID'] == 'YES';
$bAskButton = $arResult['PROPERTIES']['FORM_QUESTION']['VALUE_XML_ID'] == 'YES';
$bOcbButton = $arParams['SHOW_ONE_CLINK_BUY'] != 'N';
$cntVisibleChars = TSolution\Functions::getCountDisplayProperties($arParams['VISIBLE_PROP_COUNT']);

/*set array props for component_epilog*/
$templateData = array(
	'DETAIL_PAGE_URL' => $arResult['DETAIL_PAGE_URL'],
	'ORDER' => $bOrderViewBasket,
	'TIZERS' => array(
		'IBLOCK_ID' => $arResult['PROPERTIES']['LINK_TIZERS']['LINK_IBLOCK_ID'],
		'VALUE' => $arResult['TIZERS'],
	),
	'FAQ' => TSolution\Functions::getCrossLinkedItems($arResult, array('LINK_FAQ')),
	'REVIEWS' => TSolution\Functions::getCrossLinkedItems($arResult, array('LINK_REVIEWS')),
	'VACANCY' => TSolution\Functions::getCrossLinkedItems($arResult, array('LINK_VACANCY')),
	'PARTNERS' => TSolution\Functions::getCrossLinkedItems($arResult, array('LINK_PARTNERS')),
	'SALE' => TSolution\Functions::getCrossLinkedItems($arResult, array('LINK_SALE'), array('LINK_GOODS', 'LINK_GOODS_FILTER')),
	'NEWS' => TSolution\Functions::getCrossLinkedItems($arResult, array('LINK_NEWS'), array('LINK_GOODS', 'LINK_GOODS_FILTER')),
	'STAFF' => TSolution\Functions::getCrossLinkedItems($arResult, array('LINK_STAFF'), array('LINK_GOODS', 'LINK_GOODS_FILTER')),
	'ARTICLES' => TSolution\Functions::getCrossLinkedItems($arResult, array('LINK_ARTICLES'), array('LINK_GOODS', 'LINK_GOODS_FILTER')),
	'PROJECTS' => TSolution\Functions::getCrossLinkedItems($arResult, array('LINK_PROJECTS'), array('LINK_GOODS', 'LINK_GOODS_FILTER')),
	'SERVICES' => TSolution\Functions::getCrossLinkedItems($arResult, array('LINK_SERVICES'), array('LINK_GOODS', 'LINK_GOODS_FILTER')),
	'SKU' => TSolution\Functions::getCrossLinkedItems($arResult, array('LINK_SKU')),
	'GOODS' => TSolution\Functions::getCrossLinkedItems($arResult, array('LINK_GOODS', 'LINK_GOODS_FILTER'), array('LINK_GOODS')),
	'PRICES' => TSolution\Functions::getCrossLinkedItems($arResult, array('LINK_PRICES')),
	'TARIFFS' => TSolution\Functions::getCrossLinkedItems($arResult, array('LINK_TARIF')),
);

$article = $arResult['DISPLAY_PROPERTIES']['ARTICLE']['VALUE'];
$status = $arResult['DISPLAY_PROPERTIES']['STATUS']['VALUE'];
$statusCode = $arResult['DISPLAY_PROPERTIES']['STATUS']['VALUE_XML_ID'];

/* sku replace start */
$arCurrentOffer = $arResult['SKU']['CURRENT'];

if ($arCurrentOffer) {
	$oid = \Bitrix\Main\Config\Option::get(VENDOR_MODULE_ID, 'CATALOG_OID', 'oid');
	if ($oid) {
		$arResult['DETAIL_PAGE_URL'] .= '?' . $oid . '=' . $arCurrentOffer['ID'];
		$arCurrentOffer['DETAIL_PAGE_URL'] = $arResult['DETAIL_PAGE_URL'];
	}

	if ($arCurrentOffer["DISPLAY_PROPERTIES"]["ARTICLE"]["VALUE"]) {
		$article = $arCurrentOffer['DISPLAY_PROPERTIES']['ARTICLE']['VALUE'];
	}
	if ($arCurrentOffer["DISPLAY_PROPERTIES"]["STATUS"]["VALUE"]) {
		$status = $arCurrentOffer['DISPLAY_PROPERTIES']['STATUS']['VALUE'];
		$statusCode = $arCurrentOffer['DISPLAY_PROPERTIES']['STATUS']['VALUE_XML_ID'];
	}

	$arResult["DISPLAY_PROPERTIES"]["FORM_ORDER"] = $arCurrentOffer["DISPLAY_PROPERTIES"]["FORM_ORDER"];
	$arResult["DISPLAY_PROPERTIES"]["PRICE"] = $arCurrentOffer["DISPLAY_PROPERTIES"]["PRICE"];

	if ($arParams['SHOW_SKU_DESCRIPTION'] === 'Y') {
		if (strlen($arCurrentOffer["PREVIEW_TEXT"])) {
			$arResult["PREVIEW_TEXT"] = $arCurrentOffer["PREVIEW_TEXT"];
			$arResult["PREVIEW_TEXT_TYPE"] = $arCurrentOffer["PREVIEW_TEXT_TYPE"];
		}

		if (strlen($arCurrentOffer["DETAIL_TEXT"])) {
			$arResult["DETAIL_TEXT"] = $arCurrentOffer["DETAIL_TEXT"];
			$arResult["DETAIL_TEXT_TYPE"] = $arCurrentOffer["DETAIL_TEXT_TYPE"];
		}
	}

	$arResult['OFFER_PROP'] = TSolution::PrepareItemProps($arCurrentOffer['DISPLAY_PROPERTIES']);

	$dataItem = ($bOrderViewBasket ? TSolution::getDataItem($arCurrentOffer) : false);

	$templateData['CURRENT_SKU'] = [
		'ID' => $arCurrentOffer['ID'],
		'PAGE_TITLE' => $pageTitle = $arCurrentOffer['IPROPERTY_VALUES']['ELEMENT_PAGE_TITLE'] ?? $arCurrentOffer['NAME'],
		'META_TITLE' => $arCurrentOffer['IPROPERTY_VALUES']['ELEMENT_META_TITLE'] ?? $pageTitle,
	];

	if ($arParams['CHANGE_TITLE_ITEM_DETAIL'] === 'Y') {
		$arResult['NAME'] = $templateData['CURRENT_SKU']['PAGE_TITLE'];
		$arResult['IPROPERTY_VALUES']['ELEMENT_PAGE_TITLE'] = $arCurrentOffer['IPROPERTY_VALUES']['ELEMENT_PAGE_TITLE'];
	}
}

$bOrderButton = ($arResult["DISPLAY_PROPERTIES"]["FORM_ORDER"]["VALUE_XML_ID"] == "YES");
/* sku replace end */
?>

<?// top banner ?>
<? $templateData['SECTION_BNR_CONTENT'] = isset($arResult['PROPERTIES']['BNR_TOP']) && $arResult['PROPERTIES']['BNR_TOP']['VALUE_XML_ID'] == 'YES'; ?>
<? if ($templateData['SECTION_BNR_CONTENT']): ?>
	<?
	$templateData['SECTION_BNR_UNDER_HEADER'] = $arResult['PROPERTIES']['BNR_TOP_UNDER_HEADER']['VALUE_XML_ID'];
	$templateData['SECTION_BNR_COLOR'] = $arResult['PROPERTIES']['BNR_TOP_COLOR']['VALUE_XML_ID'];
	$atrTitle = $arResult['PROPERTIES']['BNR_TOP_BG']['DESCRIPTION'] ?: $arResult['PROPERTIES']['BNR_TOP_BG']['TITLE'] ?: $arResult['NAME'];
	$atrAlt = $arResult['PROPERTIES']['BNR_TOP_BG']['DESCRIPTION'] ?: $arResult['PROPERTIES']['BNR_TOP_BG']['ALT'] ?: $arResult['NAME'];
	$atrDop1 = $arResult['PROPERTIES']['BUTTON1ATTR']["VALUE"] ? $arResult['PROPERTIES']['BUTTON1ATTR']["VALUE"] : "";
	$atrDop2 = $arResult['PROPERTIES']['BUTTON2ATTR']["VALUE"] ? $arResult['PROPERTIES']['BUTTON2ATTR']["VALUE"] : "";


	//buttons
	$bannerButtons = [
		[
			'TITLE' => $arResult['PROPERTIES']['BUTTON1TEXT']['VALUE'] ?? '',
			'CLASS' => 'btn choise ' . ($arResult['PROPERTIES']['BUTTON1CLASS']['VALUE_XML_ID'] ?? 'btn-default') . ' ' . ($arResult['PROPERTIES']['BUTTON1COLOR']['VALUE_XML_ID'] ?? ''),
			'ATTR' => [
				($arResult['PROPERTIES']['BUTTON1TARGET']['VALUE_XML_ID'] === 'scroll' || !$arResult['PROPERTIES']['BUTTON1TARGET']['VALUE_XML_ID']
					? 'data-block=".right_block .detail"'
					: 'target="' . $arResult['PROPERTIES']['BUTTON1TARGET']['VALUE_XML_ID'] . '"'),
				$atrDop1
			],
			'LINK' => $arResult['PROPERTIES']['BUTTON1LINK']['VALUE'],
			'TYPE' => $arResult['PROPERTIES']['BUTTON1TARGET']['VALUE_XML_ID'] === 'scroll' || !$arResult['PROPERTIES']['BUTTON1TARGET']['VALUE_XML_ID']
				? 'anchor'
				: 'link'
		]
	];

	if ($arResult['PROPERTIES']['BUTTON2TEXT']['VALUE'] && $arResult['PROPERTIES']['BUTTON2LINK']['VALUE']) {
		$bannerButtons[] = [
			'TITLE' => $arResult['PROPERTIES']['BUTTON2TEXT']['VALUE'],
			'CLASS' => 'btn choise ' . ($arResult['PROPERTIES']['BUTTON2CLASS']['VALUE_XML_ID'] ?? 'btn-default') . ' ' . ($arResult['PROPERTIES']['BUTTON2COLOR']['VALUE_XML_ID'] ?? ''),
			'ATTR' => [
				($arResult['PROPERTIES']['BUTTON2TARGET']['VALUE_XML_ID'] ? 'target="' . $arResult['PROPERTIES']['BUTTON2TARGET']['VALUE_XML_ID'] . '"' : ''),
				$atrDop2

			],
			'LINK' => $arResult['PROPERTIES']['BUTTON2LINK']['VALUE'],
			'TYPE' => 'link',
		];
	}
	?>
	<? $this->SetViewTarget('section_bnr_content'); ?>
	<? TSolution\Functions::showBlockHtml(array(
		'FILE' => '/images/detail_banner.php',
		'PARAMS' => array(
			'TITLE' => $arResult['NAME'],
			'COLOR' => $templateData['SECTION_BNR_COLOR'],
			'TEXT' => array(
				'TOP' => $arResult['SECTION'] ? reset($arResult['SECTION']['PATH'])['NAME'] : '',
				'PREVIEW' => array(
					'TYPE' => $arResult['PREVIEW_TEXT_TYPE'],
					'VALUE' => $arResult['PREVIEW_TEXT'],
				)
			),
			'PICTURES' => array(
				'BG' => CFile::GetFileArray($arResult['PROPERTIES']['BNR_TOP_BG']['VALUE']),
				'IMG' => CFile::GetFileArray($arResult['PROPERTIES']['BNR_TOP_IMG']['VALUE']),
			),
			'BUTTONS' => $bannerButtons,
			'ATTR' => array(
				'ALT' => $atrAlt,
				'TITLE' => $atrTitle,
			),
			'TOP_IMG' => $bTopImg
		),
	)); ?>
	<? $this->EndViewTarget(); ?>
<? endif; ?>
<meta itemprop="productID" content="sku:<?= $arResult['PROPERTIES']['ARTICLE']['VALUE'] ?>" />
<meta itemprop="brand" content="<?= $arResult['PROPERTIES']['PROIZVODITEL_TEXT']['VALUE'] ?>" />

<?// detail description ?>
<? $templateData['DETAIL_TEXT'] = boolval(strlen($arResult['DETAIL_TEXT'])); ?>
<? if (strlen($arResult['DETAIL_TEXT'])): ?>
	<? $this->SetViewTarget('PRODUCT_DETAIL_TEXT_INFO'); ?>
	<div class="content catalog-detail__detailtext" itemprop="description">
		<?= $arResult['DETAIL_TEXT']; ?>
	</div>
	<? $this->EndViewTarget(); ?>
<? endif; ?>

<?// props content ?>
<? $templateData['CHARACTERISTICS'] = boolval($arResult['CHARACTERISTICS']); ?>
<? if ($arResult['CHARACTERISTICS']): ?>
	<? $this->SetViewTarget('PRODUCT_PROPS_INFO'); ?>
	<? $strGrupperType = $arParams["GRUPPER_PROPS"]; ?>
	<? if ($strGrupperType == "GRUPPER"): ?>
		<div class="props_block bordered rounded-4">
			<div class="props_block__wrapper">
				<? $APPLICATION->IncludeComponent(
					"redsign:grupper.list",
					"",
					array(
						"CACHE_TIME" => "3600000",
						"CACHE_TYPE" => "A",
						"COMPOSITE_FRAME_MODE" => "A",
						"COMPOSITE_FRAME_TYPE" => "AUTO",
						"DISPLAY_PROPERTIES" => $arResult["CHARACTERISTICS"]
					),
					$component,
					array('HIDE_ICONS' => 'Y')
				); ?>
			</div>
		</div>
	<? elseif ($strGrupperType == "WEBDEBUG"): ?>
		<div class="props_block bordered rounded-4">
			<div class="props_block__wrapper">
				<? $APPLICATION->IncludeComponent(
					"webdebug:propsorter",
					"linear",
					array(
						"IBLOCK_TYPE" => $arResult['IBLOCK_TYPE'],
						"IBLOCK_ID" => $arResult['IBLOCK_ID'],
						"PROPERTIES" => $arResult['CHARACTERISTICS'],
						"EXCLUDE_PROPERTIES" => array(),
						"WARNING_IF_EMPTY" => "N",
						"WARNING_IF_EMPTY_TEXT" => "",
						"NOGROUP_SHOW" => "Y",
						"NOGROUP_NAME" => "",
						"MULTIPLE_SEPARATOR" => ", "
					),
					$component,
					array('HIDE_ICONS' => 'Y')
				); ?>
			</div>
		</div>
	<? elseif ($strGrupperType == "YENISITE_GRUPPER"): ?>
		<div class="props_block bordered rounded-4">
			<div class="props_block__wrapper">
				<? $APPLICATION->IncludeComponent(
					'yenisite:ipep.props_groups',
					'',
					array(
						'DISPLAY_PROPERTIES' => $arResult['CHARACTERISTICS'],
						'IBLOCK_ID' => $arParams['IBLOCK_ID']
					),
					$component,
					array('HIDE_ICONS' => 'Y')
				) ?>
			</div>
		</div>
	<? else: ?>
		<? if ($arParams["PROPERTIES_DISPLAY_TYPE"] != "TABLE"): ?>
			<div class="props_block">
				<div class="props_block__wrapper flexbox row js-offers-prop">
					<? foreach ($arResult["CHARACTERISTICS"] as $propCode => $arProp): ?>
						<div class="char col-lg-3 col-md-4 col-xs-6 bordered js-prop-replace" itemprop="additionalProperty" itemscope
							itemtype="http://schema.org/PropertyValue">
							<div class="char_name font_15 color_666">
								<div
									class="props_item js-prop-title <? if ($arProp["HINT"] && $arParams["SHOW_HINTS"] == "Y") { ?>whint<? } ?>">
									<span itemprop="name"><?= $arProp["NAME"] ?></span>
								</div>
								<? if ($arProp["HINT"] && $arParams["SHOW_HINTS"] == "Y"): ?>
									<div class="hint hint--down"><span
											class="hint__icon rounded bg-theme-hover border-theme-hover bordered"><i>?</i></span>
										<div class="tooltip"><?= $arProp["HINT"] ?></div>
									</div><? endif; ?>
							</div>
							<div class="char_value font_15 color_333 js-prop-value" itemprop="value">
								<? if (count((array) $arProp["DISPLAY_VALUE"]) > 1): ?>
									<?= implode(', ', $arProp["DISPLAY_VALUE"]); ?>
								<? else: ?>
									<?= $arProp["DISPLAY_VALUE"]; ?>
								<? endif; ?>
							</div>
						</div>
					<? endforeach; ?>
					<? if ($arResult['OFFER_PROP']): ?>
						<? foreach ($arResult["OFFER_PROP"] as $propCode => $arProp): ?>
							<div class="char col-lg-3 col-md-4 col-xs-6 bordered js-prop" itemprop="additionalProperty" itemscope
								itemtype="http://schema.org/PropertyValue">
								<div class="char_name font_15 color_666">
									<div class="props_item <? if ($arProp["HINT"] && $arParams["SHOW_HINTS"] == "Y") { ?>whint<? } ?>">
										<span itemprop="name"><?= $arProp["NAME"] ?></span>
									</div>
									<? if ($arProp["HINT"] && $arParams["SHOW_HINTS"] == "Y"): ?>
										<div class="hint hint--down"><span
												class="hint__icon rounded bg-theme-hover border-theme-hover bordered"><i>?</i></span>
											<div class="tooltip"><?= $arProp["HINT"] ?></div>
										</div><? endif; ?>
								</div>
								<div class="char_value font_15 color_333" itemprop="value">
									<? if (count((array) $arProp["VALUE"]) > 1): ?>
										<?= implode(', ', $arProp["VALUE"]); ?>
									<? else: ?>
										<?= $arProp["VALUE"]; ?>
									<? endif; ?>
								</div>
							</div>
						<? endforeach; ?>
					<? endif; ?>
				</div>
			</div>
		<? else: ?>
			<div class="props_block props_block--table props_block--nbg bordered rounded-4">
				<table class="props_block__wrapper ">
					<tbody class="js-offers-prop">
						<? foreach ($arResult["CHARACTERISTICS"] as $arProp): ?>
							<tr class="char js-prop-replace" itemprop="additionalProperty" itemscope
								itemtype="http://schema.org/PropertyValue">
								<td class="char_name font_15 color_666">
									<div
										class="props_item js-prop-title <? if ($arProp["HINT"] && $arParams["SHOW_HINTS"] == "Y") { ?>whint<? } ?>">
										<span itemprop="name"><?= $arProp["NAME"] ?></span>
										<? if ($arProp["HINT"] && $arParams["SHOW_HINTS"] == "Y"): ?>
											<div class="hint hint--down"><span
													class="hint__icon rounded bg-theme-hover border-theme-hover bordered"><i>?</i></span>
												<div class="tooltip"><?= $arProp["HINT"] ?></div>
											</div><? endif; ?>
									</div>
								</td>
								<td class="char_value font_15 color_333 js-prop-value">
									<span itemprop="value">
										<? if (count((array) $arProp["DISPLAY_VALUE"]) > 1): ?>
											<?= implode(', ', $arProp["DISPLAY_VALUE"]); ?>
										<? else: ?>
											<?= $arProp["DISPLAY_VALUE"]; ?>
										<? endif; ?>
									</span>
								</td>
							</tr>
						<? endforeach; ?>
						<? if ($arResult['OFFER_PROP']): ?>
							<? foreach ($arResult["OFFER_PROP"] as $arProp): ?>
								<tr class="char js-prop" itemprop="additionalProperty" itemscope itemtype="http://schema.org/PropertyValue">
									<td class="char_name font_15 color_666">
										<div class="props_item <? if ($arProp["HINT"] && $arParams["SHOW_HINTS"] == "Y") { ?>whint<? } ?>">
											<span itemprop="name"><?= $arProp["NAME"] ?></span>
											<? if ($arProp["HINT"] && $arParams["SHOW_HINTS"] == "Y"): ?>
												<div class="hint hint--down"><span
														class="hint__icon rounded bg-theme-hover border-theme-hover bordered"><i>?</i></span>
													<div class="tooltip"><?= $arProp["HINT"] ?></div>
												</div><? endif; ?>
										</div>
									</td>
									<td class="char_value font_15 color_333">
										<span itemprop="value">
											<? if (count((array) $arProp["VALUE"]) > 1): ?>
												<?= implode(', ', $arProp["VALUE"]); ?>
											<? else: ?>
												<?= $arProp["VALUE"]; ?>
											<? endif; ?>
										</span>
									</td>
								</tr>
							<? endforeach; ?>
						<? endif; ?>
					</tbody>
				</table>
			</div>
		<? endif; ?>
	<? endif; ?>
	<? $this->EndViewTarget(); ?>
<? endif; ?>

<?// files ?>
<? $templateData['DOCUMENTS'] = boolval($arResult['DOCUMENTS']); ?>
<? if ($templateData['DOCUMENTS']): ?>
	<? $this->SetViewTarget('PRODUCT_FILES_INFO'); ?>
	<div class="doc-list-inner__list  grid-list  grid-list--items-1 grid-list--no-gap ">
		<? foreach ($arResult['DOCUMENTS'] as $arItem): ?>
			<?
			$arDocFile = TSolution::GetFileInfo($arItem);
			$docFileDescr = $arDocFile['DESCRIPTION'];
			$docFileSize = $arDocFile['FILE_SIZE_FORMAT'];
			$docFileType = $arDocFile['TYPE'];
			$bDocImage = false;
			if ($docFileType == 'jpg' || $docFileType == 'jpeg' || $docFileType == 'bmp' || $docFileType == 'gif' || $docFileType == 'png') {
				$bDocImage = true;
			}
			?>
			<div
				class="doc-list-inner__wrapper grid-list__item colored_theme_hover_bg-block grid-list-border-outer fill-theme-parent-all">
				<div class="doc-list-inner__item height-100 rounded-4 shadow-hovered shadow-no-border-hovered">
					<? if ($arDocFile): ?>
						<div class="doc-list-inner__icon-wrapper">
							<a class="file-type doc-list-inner__icon">
								<i class="file-type__icon file-type__icon--<?= $docFileType ?>"></i>
							</a>
						</div>
					<? endif; ?>
					<div class="doc-list-inner__content-wrapper">
						<div class="doc-list-inner__top">
							<? if ($arDocFile): ?>
								<? if ($bDocImage): ?>
									<a href="<?= $arDocFile['SRC'] ?>"
										class="doc-list-inner__name fancy dark_link color-theme-target switcher-title"
										data-caption="<?= htmlspecialchars($docFileDescr) ?>"><?= $docFileDescr ?></a>
								<? else: ?>
									<a href="<?= $arDocFile['SRC'] ?>" target="_blank"
										class="doc-list-inner__name dark_link color-theme-target switcher-title"
										title="<?= htmlspecialchars($docFileDescr) ?>">
										<?= $docFileDescr ?>
									</a>
								<? endif; ?>
								<div class="doc-list-inner__label"><?= $docFileSize ?></div>
							<? else: ?>
								<div class="doc-list-inner__name switcher-title"><?= $docFileDescr ?></div>
							<? endif; ?>
							<? if ($arDocFile): ?>
								<? if ($bDocImage): ?>
									<a class="doc-list-inner__icon-preview-image doc-list-inner__link-file fancy fill-theme-parent"
										data-caption="<?= htmlspecialchars($docFileDescr) ?>" href="<?= $arDocFile['SRC'] ?>">
										<?= TSolution::showIconSvg('image-preview fill-theme-target', SITE_TEMPLATE_PATH . '/images/svg/preview_image.svg'); ?>
									</a>
								<? else: ?>
									<a class="doc-list-inner__icon-preview-image doc-list-inner__link-file fill-theme-parent"
										target="_blank" href="<?= $arDocFile['SRC'] ?>">
										<?= TSolution::showIconSvg('image-preview fill-theme-target', SITE_TEMPLATE_PATH . '/images/svg/file_download.svg'); ?>
									</a>
								<? endif; ?>
							<? endif; ?>
						</div>
					</div>
				</div>
			</div>
		<? endforeach; ?>
	</div>
	<? $this->EndViewTarget(); ?>
<? endif; ?>

<?
// event for manipulation of templateData
foreach (GetModuleEvents(VENDOR_MODULE_ID, 'onAsproCatalogElementTemplateData', true) as $arEvent)
	ExecuteModuleEventEx($arEvent, [&$templateData, $arResult, $this]);
?>

<?// big gallery ?>
<? $templateData['BIG_GALLERY'] = boolval($arResult['BIG_GALLERY']); ?>
<? if ($arResult['BIG_GALLERY']): ?>
	<? $bShowSmallGallery = $arParams['TYPE_BIG_GALLERY'] === 'SMALL'; ?>
	<? $this->SetViewTarget('PRODUCT_BIG_GALLERY_INFO'); ?>
	<?// gallery view swith ?>
	<div class="gallery-view_switch">
		<div class="flexbox flexbox--direction-row flexbox--align-center">
			<div class="gallery-view_switch__count color_666 font_13">
				<div class="gallery-view_switch__count-wrapper gallery-view_switch__count-wrapper--small"
					<?= ($bShowSmallGallery ? "" : "style='display:none;'"); ?>>
					<span class="gallery-view_switch__count-value"><?= count((array) $arResult['BIG_GALLERY']); ?></span>
					<?= Loc::getMessage('PHOTO'); ?>
					<span class="gallery-view_switch__count-separate">&mdash;</span>
				</div>
				<div class="gallery-view_switch__count-wrapper gallery-view_switch__count-wrapper--big"
					<?= ($bShowSmallGallery ? "style='display:none;'" : ""); ?>>
					<span class="gallery-view_switch__count-value">1/<?= count((array) $arResult['BIG_GALLERY']); ?></span>
					<span class="gallery-view_switch__count-separate">&mdash;</span>
				</div>
			</div>
			<div class="gallery-view_switch__icons-wrapper">
				<span
					class="gallery-view_switch__icons<?= (!$bShowSmallGallery ? ' active' : '') ?> gallery-view_switch__icons--big"
					title="<?= Loc::getMessage("BIG_GALLERY"); ?>"><?= TSolution::showIconSvg("gallery", SITE_TEMPLATE_PATH . "/images/svg/gallery_alone.svg", "", "colored_theme_hover_bg-el-svg", true, false); ?></span>
				<span
					class="gallery-view_switch__icons<?= ($bShowSmallGallery ? ' active' : '') ?> gallery-view_switch__icons--small"
					title="<?= Loc::getMessage("SMALL_GALLERY"); ?>"><?= TSolution::showIconSvg("gallery", SITE_TEMPLATE_PATH . "/images/svg/gallery_list.svg", "", "colored_theme_hover_bg-el-svg", true, false); ?></span>
			</div>
		</div>
	</div>

	<?// gallery big ?>
	<div class="gallery-big" <?= ($bShowSmallGallery ? ' style="display:none;"' : ''); ?>>
		<div class="owl-carousel appear-block owl-carousel--outer-dots owl-carousel--nav-hover-visible owl-bg-nav owl-carousel--light owl-carousel--button-wide owl-carousel--button-offset-half"
			data-plugin-options='{"items": "1", "autoplay" : false, "autoplayTimeout" : "3000", "smartSpeed":1000, "dots": true, "dotsContainer": false, "nav": true, "loop": false, "index": true, "margin": 0}'>
			<? foreach ($arResult['BIG_GALLERY'] as $arPhoto): ?>
				<div class="item">
					<a href="<?= $arPhoto['DETAIL']['SRC'] ?>" class="fancy" data-fancybox="big-gallery" target="_blank"
						title="<?= $arPhoto['TITLE'] ?>">
						<img data-src="<?= $arPhoto['PREVIEW']['src'] ?>" src="<?= $arPhoto['PREVIEW']['src'] ?>"
							class="img-responsive inline lazy rounded-4" title="<?= $arPhoto['TITLE'] ?>"
							alt="<?= $arPhoto['ALT'] ?>" />
					</a>
				</div>
			<? endforeach; ?>
		</div>
	</div>

	<?// gallery small ?>
	<div class="gallery-small" <?= ($bShowSmallGallery ? '' : ' style="display:none;"'); ?>>
		<div class="grid-list grid-list--gap-20">
			<? foreach ($arResult['BIG_GALLERY'] as $arPhoto): ?>
				<div class="gallery-item-wrapper">
					<div class="item rounded-4">
						<a href="<?= $arPhoto['DETAIL']['SRC'] ?>" class="fancy" data-fancybox="small-gallery" target="_blank"
							title="<?= $arPhoto['TITLE'] ?>">
							<img data-src="<?= $arPhoto['PREVIEW']['src'] ?>" src="<?= $arPhoto['PREVIEW']['src'] ?>"
								class="lazy img-responsive inline rounded-4" title="<?= $arPhoto['TITLE'] ?>"
								alt="<?= $arPhoto['ALT'] ?>" />
						</a>
					</div>
				</div>
			<? endforeach; ?>
		</div>
	</div>
	<? $this->EndViewTarget(); ?>
<? endif; ?>

<?// video ?>
<?
$templateData['VIDEO'] = boolval($arResult['VIDEO']);
?>
<? if ($arResult['VIDEO']): ?>
	<? $this->SetViewTarget('PRODUCT_VIDEO_INFO'); ?>
	<? TSolution\Functions::showBlockHtml([
		'FILE' => 'video/detail_video_block.php',
		'PARAMS' => [
			'VIDEO' => $arResult['VIDEO'],
		],
	]) ?>
	<? $this->EndViewTarget(); ?>
<? endif; ?>

<? $this->SetViewTarget('PRODUCT_SIDE_INFO'); ?>
<div class="catalog-detail__sticky-panel sticky-block rounded-4">
	<div class="catalog-detail__sticky-panel-wrapper">
		<? ob_start(); ?>

		<div class="catalog-detail__buy-block" itemprop="offers" itemscope itemtype="http://schema.org/Offer"
			data-id="<?= $arResult['ID'] ?>" <?= ($bOrderViewBasket ? ' data-item="' . $dataItem . '"' : '') ?>>
			<link itemprop="availability" href="https://schema.org/InStock" />
			<div style="position:relative">
				<div class="catalog-detail__title js-popup-title switcher-title color_333 font_15">
					<span><?= $arResult['NAME'] ?></span>
				</div>
			</div>

			<div
				class="line-block line-block--20 line-block--16-vertical line-block--align-normal flexbox--wrap flexbox--justify-beetwen">
				<div class="line-block__item catalog-detail__price catalog-detail__info--margined js-popup-price">
					<?= TSolution\Functions::showPrice([
						'ITEM' => ($arCurrentOffer ? $arCurrentOffer : $arResult),
						'PARAMS' => $arParams,
						'SHOW_SCHEMA' => true,
						'BASKET' => $bOrderViewBasket,
					]); ?>
					<meta itemprop="priceCurrency" content="RUB">
				</div>

				<div class="line-block__item catalog-detail__countdown catalog-detail__info--margined">
					<? if (
						$arParams["SHOW_DISCOUNT_TIME"] == "Y" &&
						$arResult['DISPLAY_PROPERTIES']['DATE_COUNTER']['VALUE']
					): ?>
						<? TSolution\Functions::showDiscountCounter([
							'TYPE' => 'type-1',
							'ICONS' => true,
							'DATE' => $arResult['DISPLAY_PROPERTIES']['DATE_COUNTER']['VALUE'],
							'ITEM' => $arResult
						]); ?>
					<? endif; ?>
				</div>
			</div>

			<? if (strlen($status) || strlen($article)): ?>
				<div class="catalog-detail__info-tech">
					<div class="line-block line-block--20 flexbox--wrap js-popup-info">
						<?// element status ?>
						<? if (strlen($status)): ?>
							<div class="line-block__item font_13">
								<? if ($bUseSchema): ?>
									<?= TSolution\Functions::showSchemaAvailabilityMeta($statusCode); ?>
								<? endif; ?>
								<span class="status-icon <?= $statusCode ?> js-replace-status" data-state="<?= $statusCode ?>"
									data-code="<?= $arResult['DISPLAY_PROPERTIES']['STATUS']['VALUE_XML_ID'] ?>"
									data-value="<?= $arResult['DISPLAY_PROPERTIES']['STATUS']['VALUE'] ?>"><?= $status ?></span>
							</div>
						<? endif; ?>

						<?// element article ?>
						<? if (strlen($article)): ?>
							<div class="line-block__item font_13 color_999">
								<span class="article"><?= GetMessage('S_ARTICLE') ?>&nbsp;<span class="js-replace-article"
										data-value="<?= $arResult['DISPLAY_PROPERTIES']['ARTICLE']['VALUE'] ?>"><?= $article ?></span></span>
							</div>
						<? endif; ?>
					</div>
				</div>
			<? endif; ?>
			<button id="pdf-export-btn" type="button"
				style="margin-top: 19px; margin-bottom: 19px; width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; background: #f5f5f5; border: 1px solid #ddd; border-radius: 6px; padding: 8px 18px 8px 12px; font-size: 15px; color: #333; cursor: pointer; transition: background 0.2s;">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none">
					<path
						d="M6 2h9a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2Zm0 0v20M9 8h6m-6 4h6m-6 4h6"
						stroke="#d32f2f" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
					<rect x="2" y="2" width="20" height="20" rx="4" stroke="#d32f2f" stroke-width="1.5" />
				</svg>
				Сохранить в PDF
			</button>
			<div class="messenger messenger--detail-page">
				<a href="https://wa.me/79214398887" target="_blank">
					<svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 26 26" fill="none">
						<path fill-rule="evenodd" clip-rule="evenodd"
							d="M21.7313 3.9347C19.3401 1.54066 16.1599 0.221613 12.7719 0.220215C5.79074 0.220215 0.109029 5.90177 0.106233 12.8848C0.105275 15.1171 0.688398 17.2962 1.79682 19.2169L0 25.78L6.71429 24.0187C8.56434 25.0279 10.6472 25.5597 12.7668 25.5604H12.7721C19.7526 25.5604 25.4349 19.8784 25.4375 12.895C25.4389 9.51061 24.1227 6.32861 21.7313 3.9347ZM12.7719 23.4213H12.7675C10.8787 23.4205 9.02609 22.9129 7.40955 21.954L7.02536 21.7257L3.04098 22.771L4.10443 18.8863L3.85402 18.488C2.80024 16.8119 2.24375 14.8747 2.24471 12.8856C2.24691 7.08143 6.96949 2.35933 12.7762 2.35933C15.588 2.36025 18.2312 3.45665 20.2187 5.44648C22.2061 7.43631 23.3001 10.0812 23.2991 12.8942C23.2967 18.6988 18.5744 23.4213 12.7719 23.4213ZM18.5463 15.537C18.2299 15.3785 16.6739 14.6132 16.3837 14.5074C16.0939 14.4018 15.8826 14.3492 15.6719 14.6659C15.4608 14.9826 14.8544 15.6955 14.6697 15.9066C14.485 16.1179 14.3006 16.1443 13.9841 15.9859C13.6676 15.8275 12.6479 15.4932 11.439 14.4151C10.4983 13.5759 9.86322 12.5396 9.67851 12.2229C9.49412 11.9059 9.67691 11.7511 9.81733 11.577C10.1599 11.1516 10.503 10.7056 10.6084 10.4945C10.714 10.2832 10.6612 10.0984 10.5819 9.94006C10.503 9.78171 9.87009 8.22399 9.60642 7.59015C9.34935 6.97332 9.08864 7.05659 8.89426 7.04696C8.70987 7.03774 8.4988 7.03586 8.28773 7.03586C8.07679 7.03586 7.73388 7.11494 7.44374 7.43196C7.15372 7.74882 6.33628 8.51434 6.33628 10.0721C6.33628 11.6298 7.47026 13.1346 7.62845 13.3458C7.7866 13.5571 9.8601 16.7535 13.0346 18.1242C13.7897 18.4506 14.3791 18.6451 14.8388 18.791C15.597 19.0318 16.2867 18.9979 16.8321 18.9164C17.4402 18.8255 18.7043 18.1508 18.9683 17.4116C19.2319 16.6723 19.2319 16.0388 19.1527 15.9066C19.0737 15.7746 18.8627 15.6955 18.5463 15.537Z"
							fill="white"></path>
					</svg>
					<span>Напишите нам</span>
				</a>
			</div>
			<? $arBtnConfig = [
				'DETAIL_PAGE' => true,
				'BASKET_URL' => false,
				'BASKET' => $bOrderViewBasket,
				'ORDER_BTN' => $bOrderButton,
				'BTN_CLASS' => 'btn-lg',
				'BTN_CLASS_MORE' => 'bg-theme-target border-theme-target btn-wide',
				'BTN_IN_CART_CLASS' => 'btn-lg btn-wide',
				'BTN_CALLBACK_CLASS' => 'btn-transparent-border',
				'BTN_OCB_CLASS' => 'btn-transparent-border btn-ocb',
				'SHOW_COUNTER' => false,
				'ONE_CLICK_BUY' => $bOcbButton,
				'QUESTION_BTN' => $bAskButton,
				'DISPLAY_COMPARE' => $arParams['DISPLAY_COMPARE'],
				'CATALOG_IBLOCK_ID' => $arResult['IBLOCK_ID'],
				'ITEM_ID' => $arResult['ID'],
				'ASK_FORM_ID' => $arParams['ASK_FORM_ID'],
			]; ?>
			<div class="catalog-detail__cart js-replace-btns js-config-btns"
				data-btn-config='<?= str_replace('\'', '"', CUtil::PhpToJSObject($arBtnConfig, false, true)) ?>'>
				<?= TSolution\Functions::showBasketButton(
					array_merge(
						$arBtnConfig,
						[
							'ITEM' => ($arCurrentOffer ? $arCurrentOffer : $arResult),
							'PARAMS' => $arParams,
						]
					)
				); ?>
			</div>

			<? if (strlen(trim($arResult['INCLUDE_CONTENT']))): ?>
				<div class="catalog-detail__garanty block-with-icon">
					<?= TSolution::showIconSvg("icon block-with-icon__icon", SITE_TEMPLATE_PATH . '/images/svg/catalog/info_big.svg', '', '', true, false); ?>
					<div class="block-with-icon__text font_13 font_666">
						<?= $arResult['INCLUDE_CONTENT'] ?>
					</div>
				</div>
			<? endif; ?>
		</div>
		<?//show sale block ?>
		<? if ($templateData['SALE']['VALUE'] && $templateData['SALE']['IBLOCK_ID']): ?>
			<? $GLOBALS['arrSaleFilter'] = array('ID' => $templateData['SALE']['VALUE']); ?>
			<? ob_start(); ?>
			<? $APPLICATION->IncludeComponent(
				"bitrix:news.list",
				"sale-linked",
				array(
					"IBLOCK_TYPE" => "aspro_" . VENDOR_SOLUTION_NAME . "_content",
					"IBLOCK_ID" => $templateData['SALE']['IBLOCK_ID'],
					"NEWS_COUNT" => "20",
					"SORT_BY1" => "SORT",
					"SORT_ORDER1" => "ASC",
					"SORT_BY2" => "ID",
					"SORT_ORDER2" => "DESC",
					"FILTER_NAME" => "arrSaleFilter",
					"FIELD_CODE" => array(
						0 => "NAME",
						1 => "PREVIEW_TEXT",
						2 => "PREVIEW_PICTURE",
						3 => "DATE_ACTIVE_FROM",
						4 => "ACTIVE_TO",
						5 => "",
					),
					"PROPERTY_CODE" => array(
						0 => "PERIOD",
						1 => "REDIRECT",
						2 => "SALE_NUMBER",
						3 => "",
					),
					"CHECK_DATES" => "Y",
					"DETAIL_URL" => "",
					"AJAX_MODE" => "N",
					"AJAX_OPTION_JUMP" => "N",
					"AJAX_OPTION_STYLE" => "Y",
					"AJAX_OPTION_HISTORY" => "N",
					"CACHE_TYPE" => "A",
					"CACHE_TIME" => "36000000",
					"CACHE_FILTER" => "Y",
					"CACHE_GROUPS" => "N",
					"PREVIEW_TRUNCATE_LEN" => "",
					"ACTIVE_DATE_FORMAT" => "d.m.Y",
					"SET_TITLE" => "N",
					"SET_STATUS_404" => "N",
					"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
					"ADD_SECTIONS_CHAIN" => "N",
					"HIDE_LINK_WHEN_NO_DETAIL" => "N",
					"PARENT_SECTION" => "",
					"PARENT_SECTION_CODE" => "",
					"INCLUDE_SUBSECTIONS" => "Y",
					"PAGER_TEMPLATE" => ".default",
					"DISPLAY_TOP_PAGER" => "N",
					"DISPLAY_BOTTOM_PAGER" => "Y",
					"PAGER_TITLE" => "",
					"PAGER_SHOW_ALWAYS" => "N",
					"PAGER_DESC_NUMBERING" => "N",
					"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
					"PAGER_SHOW_ALL" => "N",
					"VIEW_TYPE" => "table",
					"BIG_BLOCK" => "Y",
					"COUNT_IN_LINE" => "2",

					"COMPACT" => true,
					"ELEMENT_TITLE" => "",
				),
				false,
				array("HIDE_ICONS" => "Y")
			); ?>
			<? $html = trim(ob_get_clean()); ?>
			<? if ($html && strpos($html, 'error') === false): ?>
				<div class="catalog-detail__sale">
					<?= $html ?>
				</div>
			<? endif; ?>
		<? endif; ?>
		<?= $buyBlockHtml = ob_get_clean(); ?>
	</div>
</div>
<? $this->EndViewTarget(); ?>

<div class="catalog-detail__top-info flexbox flexbox--direction-row flexbox--wrap-nowrap">
	<? //meta ?>
	<meta itemprop="name"
		content="<?= $name = strip_tags(!empty($arResult['IPROPERTY_VALUES']['ELEMENT_PAGE_TITLE']) ? $arResult['IPROPERTY_VALUES']['ELEMENT_PAGE_TITLE'] : $arResult['NAME']) ?>" />
	<link itemprop="url" href="<?= $arResult['DETAIL_PAGE_URL'] ?>" />
	<meta itemprop="category" content="<?= $arResult['CATEGORY_PATH'] ?>" />
	<meta itemprop="description"
		content="<?= (strlen(strip_tags($arResult['PREVIEW_TEXT'])) ? strip_tags($arResult['PREVIEW_TEXT']) : (strlen(strip_tags($arResult['DETAIL_TEXT'])) ? strip_tags($arResult['DETAIL_TEXT']) : $name)) ?>" />
	<meta itemprop="sku" content="<?= $arResult['ID']; ?>" />

	<? if ($arResult['SKU_CONFIG']): ?>
		<div class="js-sku-config"
			data-value='<?= str_replace('\'', '"', CUtil::PhpToJSObject($arResult['SKU_CONFIG'], false, true)) ?>'></div>
	<? endif; ?>

	<?
	$topGallery = new TSolution\Product\DetailGallery([
		'ITEM' => $arResult,
		'CURRENT_OFFER' => $arCurrentOffer,
		'PARAMS' => $arParams,
	]);
	$topGallery->show();
	?>

	<div class="catalog-detail__main">
		<? if ($arResult['SKU']['PROPS']): ?>
			<div class="catalog-block__offers1">
				<div class="sku-props sku-props--detail" data-site-id="<?= SITE_ID; ?>"
					data-item-id="<?= $arResult['ID']; ?>" data-iblockid="<?= $arResult['IBLOCK_ID']; ?>"
					data-offer-id="<?= $arCurrentOffer['ID']; ?>"
					data-offer-iblockid="<?= $arCurrentOffer['IBLOCK_ID']; ?>">
					<div
						class="line-block line-block--flex-wrap line-block--flex-100 line-block--40 line-block--align-flex-end">
						<?= TSolution\CSKUTemplate::showSkuPropsHtml($arResult['SKU']['PROPS']) ?>
					</div>
				</div>
			</div>
		<? endif; ?>
		<? if (strlen($arResult['PREVIEW_TEXT'])): ?>
			<div class="catalog-detail__previewtext" itemprop="description">
				<div class="text-block font_14 color_666">
					<?// element preview text ?>
					<? if ($arResult['PREVIEW_TEXT_TYPE'] == 'text'): ?>
						<p><?= $arResult['PREVIEW_TEXT'] ?></p>
					<? else: ?>
						<?= $arResult['PREVIEW_TEXT'] ?>
					<? endif; ?>
				</div>
				<? if (strlen($arResult['DETAIL_TEXT'])): ?>
					<span class="more-char-link font_14">
						<span class="choise dotted" data-block="desc"><?= Loc::getMessage('MORE_TEXT_BOTTOM') ?></span>
					</span>
				<? endif; ?>
			</div>
		<? endif; ?>

		<div class="catalog-detail__main-parts line-block line-block--48">
			<div class="catalog-detail__main-part catalog-detail__main-part--left flex-1 line-block__item">
				<? if ($arResult['CHARACTERISTICS'] && $cntVisibleChars): ?>
					<div class="char-side">
						<div class="char-side__title font_15 color_333">
							<?= ($arParams["T_CHARACTERISTICS"] ? $arParams["T_CHARACTERISTICS"] : Loc::getMessage("T_CHARACTERISTICS")); ?>
						</div>
						<div class="properties list font_14">
							<?
							$cntChars = count((array) $arResult['CHARACTERISTICS']);
							if ($cntChars <= $cntVisibleChars) {
								$templateData['CHARACTERISTICS'] = false;
							}
							$j = 0;
							?>
							<div
								class="properties__container properties <?= (!$templateData['CHARACTERISTICS'] ? 'js-offers-prop' : ''); ?>">
								<? foreach ($arResult['CHARACTERISTICS'] as $arProp): ?>
									<? if ($j < $cntVisibleChars): ?>
										<div class="properties__item js-prop-replace" itemprop="additionalProperty" itemscope
											itemtype="https://schema.org/PropertyValue">
											<div class="properties__title properties__item--inline color_999 js-prop-title">
												<span itemprop="name"><?= $arProp['NAME'] ?></span>
												<? if ($arProp["HINT"] && $arParams["SHOW_HINTS"] == "Y"): ?>
													<div class="hint hint--down">
														<span
															class="hint__icon rounded bg-theme-hover border-theme-hover bordered"><i>?</i></span>
														<div class="tooltip"><?= $arProp["HINT"] ?></div>
													</div>
												<? endif; ?>
											</div>
											<div class="properties__hr properties__item--inline color_666">&mdash;</div>
											<div class="properties__value color_333 properties__item--inline js-prop-value"
												itemprop="value">
												<? if (count((array) $arProp["DISPLAY_VALUE"]) > 1): ?>
													<?= implode(', ', $arProp["DISPLAY_VALUE"]); ?>
												<? else: ?>
													<?= $arProp["DISPLAY_VALUE"]; ?>
												<? endif; ?>
											</div>
										</div>
										<? $j++; ?>
									<? endif; ?>
								<? endforeach; ?>
								<? if ($arResult['OFFER_PROP']): ?>
									<? foreach ($arResult['OFFER_PROP'] as $arProp): ?>
										<? if ($j < $cntVisibleChars): ?>
											<div class="properties__item js-prop">
												<div class="properties__title properties__item--inline color_999">
													<?= $arProp['NAME'] ?>
												</div>
												<div class="properties__hr properties__item--inline color_666">&mdash;</div>
												<div class="properties__value color_333 properties__item--inline">
													<? if (count((array) $arProp["VALUE"]) > 1): ?>
														<?= implode(', ', $arProp["VALUE"]); ?>
													<? else: ?>
														<?= $arProp["VALUE"]; ?>
													<? endif; ?>
												</div>
											</div>
										<? endif; ?>
									<? endforeach; ?>
								<? endif; ?>
							</div>
						</div>
						<? if ($cntChars > $cntVisibleChars): ?>
							<span class="more-char-link font_14">
								<span class="choise dotted" data-block="char"><?= Loc::getMessage('MORE_CHAR_BOTTOM'); ?></span>
							</span>
						<? endif; ?>
					</div>
				<? endif; ?>

				<?/*= print "<pre>";print_r($arResult['SECTION']['ID']);print "</pre>"; */ ?>

				<!--------------- My-sert ----------------->
				<? include_once('serts.php'); ?>


				<? if (
					$arResult['BRAND_ITEM'] ||
					strlen($arResult['INCLUDE_PRICE'])
				): ?>
				<div class="catalog-detail__info-bc">
					<? if ($arResult['BRAND_ITEM']): ?>
					<div class="brand-detail">
						<div class="line-block line-block--24 flexbox--wrap brand-detail-info">
							<? if ($arResult['BRAND_ITEM']["IMAGE"]): ?>
							<div class="line-block__item">
								<div class="brand-detail-info__image"><a
										href="<?= $arResult['BRAND_ITEM']["DETAIL_PAGE_URL"]; ?>"><img
											src="<?= $arResult['BRAND_ITEM']["IMAGE"]["src"]; ?>"
											alt="<?= $arResult['BRAND_ITEM']["NAME"]; ?>"
											title="<?= $arResult['BRAND_ITEM']["NAME"]; ?>" itemprop="image"></a></div>
							</div>
							<? endif; ?>
							<div class="line-block__item">
								<div class="brand-detail-info__preview">
									<?/*if($arResult['SECTION']):?>
						  <div class="brand-detail-info__link"><a href="<?=$arResult['SECTION']['SECTION_PAGE_URL']?>filter/brand-is-<?=$arResult['BRAND_ITEM']['CODE']?>/apply/" target="_blank"><?=GetMessage("ITEMS_BY_SECTION")?></a></div>
					  <?endif;*/ ?>
									<div class="brand-detail-info__link"><a class="dark_link color-theme-hover font_13"
											href="<?= $arResult['BRAND_ITEM']["DETAIL_PAGE_URL"]; ?>" target="_blank">
											<?= GetMessage("ITEMS_BY_BRAND", array("#BRAND#" => $arResult['BRAND_ITEM']["NAME"])) ?>
										</a></div>
								</div>
							</div>
						</div>
					</div>
					<? endif; ?>

					<? if (strlen(trim($arResult['INCLUDE_PRICE']))): ?>
					<div class="price_txt font_13 color_999">
						<?= $arResult['INCLUDE_PRICE'] ?>
                        <br><br>
                        <?php
                        if (is_array($arResult['SECTION']['ID']) || isset($arResult['SECTION']['ID'])) {
                            $categoryId = $arResult['SECTION']['ID']; // Получаем ID категории текущего товара
                            if ($categoryId == 850) { // Проверяем ID категории
                                ?>
                                <div class="special-text">
                                    Цены могут варьироваться в зависимости от выбранной комплектации и наполнения.
                                    Для получения более точной стоимости оформите заявку, и наш менеджер свяжется с
                                    вами для уточнения окончательной цены.
                                </div>
                                <?php
                            }
                        }
                        ?>
					</div>
					<? endif; ?>
				</div>
				<? endif; ?>
			</div>

			<div
				class="catalog-detail__main-part catalog-detail__main-part--right flex-1 line-block__item js-popup-block-adaptive">
				<?= $buyBlockHtml ?>
			</div>
		</div>
	</div>
</div>

<template class="props-template">
	<? TSolution\Product\Template::showPropView(['VIEW' => TSolution\Product\Template::VIEW_DETAIL]); ?>
</template>


<script>
	document.addEventListener("DOMContentLoaded", function () {
		const pdfBtn = document.getElementById('pdf-export-btn');
		if (pdfBtn) {
			pdfBtn.addEventListener('click', async function () {
				console.log("Кнопка PDF нажата");

				const imageToDataURL = async (url) => {
					return new Promise((resolve, reject) => {
						const img = new Image();
						img.crossOrigin = 'Anonymous';
						img.onload = function () {
							const canvas = document.createElement('canvas');
							const ctx = canvas.getContext('2d');
							canvas.width = img.width;
							canvas.height = img.height;
							ctx.drawImage(img, 0, 0);
							resolve(canvas.toDataURL('image/jpeg', 0.8));
						};
						img.onerror = function () {
							reject(new Error('Не удалось загрузить изображение'));
						};
						img.src = url;
					});
				};

				const logoUrl = "data:image/jpeg;base64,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"; // Замените на актуальный путь к логотипу

				const contactInfo = [
					{ text: "Телефон: 8 800 551-08-86", margin: [0, 5, 0, 0] },
					{ text: "Email: info@energo-pipe.ru", margin: [0, 5, 0, 0] },
					{ text: "Адрес: Москва, ул. Шарикоподшипниковская, д. 38, стр.1, ТЦ \"Меркурий\", 3 стаж, пом. 329", margin: [0, 5, 0, 0] },
				];

				const productName = document.querySelector('.topic__heading #pagetitle')?.textContent?.trim() ||
					document.querySelector('h1')?.textContent?.trim() ||
					'<?= CUtil::JSEscape($arResult['NAME']) ?>';

			const productPrice = document.querySelector('.price__new-val.font_17')?.textContent?.trim() || 
								document.querySelector('.catalog-detail__price')?.textContent?.trim() || 
								'Цена не указана';

			const descriptionElement = document.querySelector('.content.catalog-detail__detailtext');
			let productDescription = '';
			
			if (descriptionElement) {
				const clone = descriptionElement.cloneNode(true);
	
				const unwantedElements = clone.querySelectorAll('.more-char-link, .show-more-link, script, style');
				unwantedElements.forEach(el => el.remove());
				
				productDescription = clone.textContent.trim();
				
				if (productDescription.length > 1000) {
					productDescription = productDescription.substring(0, 1000) + '...';
				}
			}

			let productImageDataURL = '';
			const productImageElement = document.querySelector('.detail .catalog-detail__gallery-slider .catalog-detail__gallery__item img[src]');
			if (productImageElement) {
				try {
					console.log("Конвертируем картинку в dataURL...");
					productImageDataURL = await imageToDataURL(productImageElement.src);
					console.log("Картинка успешно конвертирована");
				} catch (error) {
					console.error("Ошибка конвертации картинки:", error);
				}
			}

			let lotProps = [];
			
			const getSafeText = (element) => {
				if (!element) return '';
				return element.textContent?.trim() || '';
			};

			const cleanText = (text) => {
				return text.replace(/<[^>]*>/g, '').trim();
			};

			const table = document.querySelector('table.props_block__wrapper');
			if (table) {
				const propertyRows = table.querySelectorAll('tr[itemprop="additionalProperty"][itemtype*="PropertyValue"]');
				propertyRows.forEach(row => {
					const nameCell = row.querySelector('td:first-child [itemprop="name"]');
					const valueCell = row.querySelector('td:last-child [itemprop="value"]');

					let name = '';
					let value = '';

					if (nameCell && valueCell) {
						name = getSafeText(nameCell);
						value = getSafeText(valueCell);
					} else {
						const nameCellDirect = row.querySelector('td:first-child');
						const valueCellDirect = row.querySelector('td:last-child');
						if (nameCellDirect && valueCellDirect) {
							name = cleanText(getSafeText(nameCellDirect));
							value = cleanText(getSafeText(valueCellDirect));
						}
					}

					if (name && value && name !== value) {
						lotProps.push([
							{ text: String(name), style: 'propertyName' },
							{ text: String(value), style: 'propertyValue', alignment: 'center' }
						]);
					}
				});
			} else {
				const divContainer = document.querySelector('div.properties__container');
				if (divContainer) {
					const propertyItems = divContainer.querySelectorAll('.properties__item');
					propertyItems.forEach(item => {
						const nameElement = item.querySelector('.properties__title span[itemprop="name"]');
						const valueElement = item.querySelector('.properties__value[itemprop="value"]');
						
						let name = '';
						let value = '';

						if (nameElement && valueElement) {
							name = getSafeText(nameElement);
							value = getSafeText(valueElement);
						} else {
							const nameElementAlt = item.querySelector('.properties__title');
							const valueElementAlt = item.querySelector('.properties__value');
							if (nameElementAlt && valueElementAlt) {
								name = cleanText(getSafeText(nameElementAlt));
								value = cleanText(getSafeText(valueElementAlt));
							}
						}

						if (name && value && name !== value) {
							lotProps.push([
								{ text: String(name), style: 'propertyName' },
								{ text: String(value), style: 'propertyValue', alignment: 'center' }
							]);
						}
					});
				}
			}

			console.log("Найдено свойств:", lotProps.length);
			
			const content = [
				{
					columns: [
						logoUrl ? 
							{ 
								image: await imageToDataURL(logoUrl).catch(() => ''),
								width: 150, 
								fit: [150, 150] 
							} : 
							{ text: "", width: 150 },
						{ 
							stack: contactInfo, 
							alignment: 'right',
							fontSize: 10
						}
					],
					margin: [0, 0, 0, 20],
				},
				{ 
					canvas: [{ type: 'line', x1: 0, y1: 5, x2: 515, y2: 5, lineWidth: 1, lineColor: '#cccccc' }],
					margin: [0, 0, 0, 20]
				}
			];

			const productInfoColumns = [];

			if (productImageDataURL) {
				productInfoColumns.push({
					image: productImageDataURL,
					width: 150,
					fit: [150, 150],
					margin: [0, 0, 20, 0]
				});
			}
			
			productInfoColumns.push({
				stack: [
					{ 
						text: productName, 
						style: 'productTitle',
						margin: [0, 0, 0, 10]
					},
					{ 
						text: `Цена: ${productPrice}`, 
						style: 'productPrice',
						margin: [0, 0, 0, 10]
					}
				],
				width: productImageDataURL ? '*' : 'auto'
			});

			content.push({
				columns: productInfoColumns,
				margin: [0, 0, 0, 20]
			});

			if (productDescription) {
				content.push({ 
					text: 'Описание товара:', 
					style: 'sectionHeader',
					margin: [0, 0, 0, 5]
				});
				
				content.push({ 
					text: productDescription, 
					style: 'productDescription',
					margin: [0, 0, 0, 20]
				});
			}

			if (lotProps.length > 0) {
				content.push({ 
					text: 'Характеристики товара', 
					style: 'sectionHeader',
					margin: [0, 0, 0, 10]
				});

				const tableBody = [
					[
						{ text: 'Свойство', style: 'tableHeader', alignment: 'left' },
						{ text: 'Значение', style: 'tableHeader', alignment: 'center' }
					],
					...lotProps
				];

				content.push({
					table: {
						headerRows: 1,
						widths: ['40%', '60%'],
						body: tableBody
					},
					layout: {
						hLineWidth: function(i, node) {
							return (i === 0 || i === node.table.body.length) ? 1 : 0;
						},
						vLineWidth: function(i, node) {
							return 0;
						},
						hLineColor: function(i, node) {
							return '#eeeeee';
						},
						paddingLeft: function(i, node) {
							return 8;
						},
						paddingRight: function(i, node) {
							return 8;
						},
						paddingTop: function(i, node) {
							return 6;
						},
						paddingBottom: function(i, node) {
							return 6;
						}
					},
					margin: [0, 0, 0, 0]
				});
			} else {
				content.push({ 
					text: 'Характеристики не найдены', 
					style: 'noData',
					margin: [0, 0, 0, 20]
				});
			}

			const docDefinition = {
				pageSize: 'A4',
				pageMargins: [40, 60, 40, 60],
				content: content,
				styles: {
					productTitle: { 
						fontSize: 18, 
						bold: true, 
						color: '#2c3e50',
						alignment: 'left'
					},
					productPrice: {
						fontSize: 16,
						bold: true,
						color: '#e74c3c',
						alignment: 'left'
					},
					sectionHeader: {
						fontSize: 14,
						bold: true,
						color: '#34495e',
						margin: [0, 10, 0, 5]
					},
					productDescription: {
						fontSize: 11,
						color: '#555555',
						lineHeight: 1.4
					},
					tableHeader: {
						bold: true,
						fontSize: 11,
						color: '#ffffff',
						fillColor: '#3498db',
						margin: [0, 4, 0, 4]
					},
					propertyName: {
						fontSize: 10,
						color: '#333333',
						bold: true,
						margin: [0, 4, 0, 4],
						alignment: 'left'
					},
					propertyValue: {
						fontSize: 10,
						color: '#666666',
						margin: [0, 4, 0, 4],
						alignment: 'center'
					},
					noData: {
						fontSize: 12,
						color: '#999999',
						italic: true,
						alignment: 'center'
					}
				},
				defaultStyle: {
					font: 'Roboto',
					lineHeight: 1.3
				},
				info: {
					title: `Информация о товаре: ${productName}`,
					author: 'https://energo-pipe.ru/',
					subject: 'Детали товара',
					keywords: `товар, информация, pdf, ${productName}`,
				}
			};

			try {
				pdfMake.fonts = {
					Roboto: {
						normal: 'https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.66/fonts/Roboto/Roboto-Regular.ttf',
						bold: 'https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.66/fonts/Roboto/Roboto-Medium.ttf',
						italics: 'https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.66/fonts/Roboto/Roboto-Italic.ttf',
						bolditalics: 'https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.66/fonts/Roboto/Roboto-MediumItalic.ttf'
					}
				};

				const fileName = `Товар_${productName.replace(/[^a-zA-Zа-яА-Я0-9\s]/g, '_')}_${new Date().toISOString().slice(0, 10)}.pdf`;

				pdfMake.createPdf(docDefinition).download(fileName);
				console.log("PDF успешно создан и скачивается.");
				
			} catch (e) {
				console.error('Ошибка при создании PDF:', e);
				alert('Произошла ошибка при создании PDF файла: ' + e.message);
			}
		});
	} else {
		console.error("Кнопка с ID 'pdf-export-btn' не найдена в DOM.");
	}
});
</script>