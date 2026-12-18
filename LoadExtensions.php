<?php

// 防止在非 MediaWiki 环境（如 IDE 语法检查）下因函数未定义而报错
if (!function_exists('wfLoadExtension')) {
    function wfLoadExtension($n, $p = null) {
    }
}

$furwikiExtensionsPath = "/www/wwwroot/mw-utils/FurryWiki-Extensions";
$furwikiSettingsPath = "/www/wwwroot/mw-utils/FurryWiki-Settings";

// A
wfLoadExtension( 'AccountInfo', "$furwikiExtensionsPath/AccountInfo/extension.json" );

wfLoadExtension( 'AbuseFilter', "$furwikiExtensionsPath/AbuseFilter/extension.json" );
$wgAbuseFilterEnableBlockedExternalDomain = true;

wfLoadExtension( 'AdvancedSearch', "$furwikiExtensionsPath/AdvancedSearch/extension.json" );

wfLoadExtension( 'AntiSpoof', "$furwikiExtensionsPath/AntiSpoof/extension.json" );

wfLoadExtension( 'ArticleCreationWorkflow', "$furwikiExtensionsPath/ArticleCreationWorkflow/extension.json" );
$wgArticleCreationLandingPage = 'FurryWiki:条目创建向导/navigate';

wfLoadExtension( 'ArticleMetaDescription', "$furwikiExtensionsPath/ArticleMetaDescription/extension.json" );

wfLoadExtension( 'Avatar', "$furwikiExtensionsPath/Avatar/extension.json" );
$wgDefaultAvatar = 'https://image.youshou.wiki/avatars/default/default.gif';
$wgMaxAvatarResolution = 512;
$wgDefaultAvatarRes = 256;
$wgAvatarEnableS3  = true;
require_once "$furwikiSettingsPath/AvatarS3Settings.php";

wfLoadExtension( 'AWS', "$furwikiExtensionsPath/AWS/extension.json" );
require_once "$furwikiSettingsPath/AWSSettings.php";

// B
wfLoadExtension( 'BetaFeatures', "$furwikiExtensionsPath/BetaFeatures/extension.json" );

// C
wfLoadExtension( 'CategoryTree', "$furwikiExtensionsPath/CategoryTree/extension.json" );

wfLoadExtension( 'Chart', "$furwikiExtensionsPath/Chart/extension.json" );
$wgChartServiceUrl = 'https://chart-renderer.qiuwen.net.cn/v1/chart/render';

wfLoadExtension( 'CheckUser', "$furwikiExtensionsPath/CheckUser/extension.json" );

wfLoadExtension( 'CirrusSearch', "$furwikiExtensionsPath/CirrusSearch/extension.json" );
/// CirrusSearch 设置
/// REL1_47 的 CirrusSearch 只支持 OpenSearch 2.x / 3.x（Elasticsearch 7.10 已在 1.47 移除，T424030），
/// 索引必须在 OpenSearch 上全量重建，详见维护脚本说明。
/// 集群连接：OpenSearch 不在本机时修改 host/port/scheme；多节点可继续追加数组项。
$wgCirrusSearchClusters = [
    'default' => [
        [
            'host'   => '127.0.0.1',
            'port'   => 9200,
            'scheme' => 'http',
        ],
    ],
];
/// 让站内搜索走 CirrusSearch（缺此行则不会启用）
$wgSearchType = 'CirrusSearch';
$wgCirrusSearchUseCompletionSuggester = 'yes';
$wgCirrusSearchPhraseSuggestUseText = true;
$wgCirrusSearchPhraseSuggestUseOpeningText = true;
$wgCirrusSearchPrefixSearchStartsWithAnyWord = true;
$wgCirrusSearchMoreLikeThisAllowedFields = [
        'title',
        'text',
        'auxiliary_text',
        'opening_text',
        'headings',
        'all'
    ];

wfLoadExtension( 'Cite', "$furwikiExtensionsPath/Cite/extension.json" );

wfLoadExtension( 'CiteThisPage', "$furwikiExtensionsPath/CiteThisPage/extension.json" );

wfLoadExtension( 'Citoid', "$furwikiExtensionsPath/Citoid/extension.json" );

wfLoadExtension( 'cldr', "$furwikiExtensionsPath/cldr/extension.json" );

wfLoadExtension( 'CodeEditor', "$furwikiExtensionsPath/CodeEditor/extension.json" );

wfLoadExtension( 'CodeMirror', "$furwikiExtensionsPath/CodeMirror/extension.json" );

wfLoadExtension( 'CommonsMetadata', "$furwikiExtensionsPath/CommonsMetadata/extension.json" );

wfLoadExtension( 'ConfirmEdit', "$furwikiExtensionsPath/ConfirmEdit/extension.json" );

wfLoadExtension( 'ConfirmEdit/FancyCaptcha', "$furwikiExtensionsPath/ConfirmEdit/FancyCaptcha/extension.json" );
$wgCaptchaClass = 'FancyCaptcha';
require_once "$furwikiSettingsPath/CaptchaKeys.php";
$wgCaptchaTriggers['edit'] = true;
$wgCaptchaTriggers['create'] = true;
$wgCaptchaTriggers['createtalk'] = true;
$wgCaptchaTriggers['addurl'] = true;
$wgCaptchaTriggers['createaccount'] = true;
$wgCaptchaTriggers['badlogin'] = true;

wfLoadExtension( 'ContributionScores', "$furwikiExtensionsPath/ContributionScores/extension.json" );
$wgContribScoreIgnoreBots = true;
$wgContribScoreIgnoreBlockedUsers = true;
$wgContribScoreIgnoreUsernames = [];
$wgContribScoresUseRealName = false;

wfLoadExtension( 'CookieWarning', "$furwikiExtensionsPath/CookieWarning/extension.json" );
$wgCookieWarningEnabled = true;
$wgCookieWarningGeoIPLookup = "none";

wfLoadExtension( 'CountDownClock', "$furwikiExtensionsPath/CountDownClock/extension.json" );

wfLoadExtension( 'CreatedPagesList', "$furwikiExtensionsPath/CreatedPagesList/extension.json" );

wfLoadExtension( 'CreateUserPage', "$furwikiExtensionsPath/CreateUserPage/extension.json" );
$wgCreateUserPage_AutoCreateUser = 'New user page';
$wgCreateUserPage_PageContent ='{{用户页}}';

// D
wfLoadExtension( 'DisableAccount', "$furwikiExtensionsPath/DisableAccount/extension.json" );

wfLoadExtension( 'DiscussionTools', "$furwikiExtensionsPath/DiscussionTools/extension.json" );

wfLoadExtension( 'Disambiguator', "$furwikiExtensionsPath/Disambiguator/extension.json" );

wfLoadExtension( 'DynamicPageList4', "$furwikiExtensionsPath/DynamicPageList4/extension.json" );

// E
wfLoadExtension( 'Echo', "$furwikiExtensionsPath/Echo/extension.json" );
/// Echo增强设置
$wgEchoEmailFooterAddress = '福瑞百科，开放的亚文化专题百科';

wfLoadExtension( 'Elastica', "$furwikiExtensionsPath/Elastica/extension.json" );

wfLoadExtension( 'EmailAuth', "$furwikiExtensionsPath/EmailAuth/extension.json" );

wfLoadExtension( 'EventLogging', "$furwikiExtensionsPath/EventLogging/extension.json" );
$wgEventLoggingBaseUri = '/beacon/event';
#$wgEventLoggingServiceUri = '/beacon/intake-analytics';
$wgEventLoggingStreamNames = true;

// F
wfLoadExtension( 'FileImporter', "$furwikiExtensionsPath/FileImporter/extension.json" );
/// FileImporter
$wgFileImporterShowInputScreen = true;
$wgFileImporterRequiredRight = 'import';

// G
wfLoadExtension( 'Gadgets', "$furwikiExtensionsPath/Gadgets/extension.json" );

// H
wfLoadExtension( 'HeaderTabs', "$furwikiExtensionsPath/HeaderTabs/extension.json" );

// I
wfLoadExtension( 'ImageMap', "$furwikiExtensionsPath/ImageMap/extension.json" );

wfLoadExtension( 'InputBox', "$furwikiExtensionsPath/InputBox/extension.json" );

wfLoadExtension( 'InterwikiExtracts', "$furwikiExtensionsPath/InterwikiExtracts/extension.json" );

// J
wfLoadExtension( 'JsonConfig', "$furwikiExtensionsPath/JsonConfig/extension.json" );
/// JsonConfig 模型和数据源注册（Chart 扩展依赖 .chart / .tab 页面）
$wgJsonConfigModels = $wgJsonConfigModels ?? [];
$wgJsonConfigs = $wgJsonConfigs ?? [];

$wgJsonConfigModels['Tabular.JsonConfig'] = 'JsonConfig\JCTabularContent';
$wgJsonConfigs['Tabular.JsonConfig'] = [
	'namespace' => 486,
	'nsName' => 'Data',
	'pattern' => '/.\.tab$/',
	'license' => 'CC0-1.0',
	'isLocal' => true,
];

$wgJsonConfigModels['Chart.JsonConfig'] = 'MediaWiki\Extension\Chart\JCChartContent';
$wgJsonConfigs['Chart.JsonConfig'] = [
	'namespace' => 486,
	'nsName' => 'Data',
	'pattern' => '/.\.chart$/',
	'license' => 'CC0-1.0',
	'isLocal' => true,
];

// L
wfLoadExtension( 'LabeledSectionTransclusion', "$furwikiExtensionsPath/LabeledSectionTransclusion/extension.json" );

wfLoadExtension( 'Linter', "$furwikiExtensionsPath/Linter/extension.json" );

wfLoadExtension( 'Lockdown', "$furwikiExtensionsPath/Lockdown/extension.json" );
require_once "$furwikiSettingsPath/Lockdowns.php";

wfLoadExtension( 'LoginNotify', "$furwikiExtensionsPath/LoginNotify/extension.json" );
/// 登录告警
$wgLoginNotifyAttemptsKnownIP = 5;
$wgLoginNotifyAttemptsNewIP = 3;

// M
wfLoadExtension( 'MassEditRegex', "$furwikiExtensionsPath/MassEditRegex/extension.json" );

wfLoadExtension( 'MassMessage', "$furwikiExtensionsPath/MassMessage/extension.json" );

wfLoadExtension( 'Math', "$furwikiExtensionsPath/Math/extension.json" );
// Math
$wgDefaultUserOptions['math'] = 'mathjax';
$wgMathValidModes = ['mathjax'];

wfLoadExtension( 'MatomoAnalytics', "$furwikiExtensionsPath/MatomoAnalytics/extension.json" );
require_once "$furwikiSettingsPath/MatomoSettings.php";

wfLoadExtension( 'MediaSearch', "$furwikiExtensionsPath/MediaSearch/extension.json" );

wfLoadExtension( 'Mermaid', "$furwikiExtensionsPath/Mermaid/extension.json" );

wfLoadExtension( 'MultiBoilerplate', "$furwikiExtensionsPath/MultiBoilerplate/extension.json" );

wfLoadExtension( 'MultimediaViewer', "$furwikiExtensionsPath/MultimediaViewer/extension.json" );

// N
wfLoadExtension( 'NewSignupPage', "$furwikiExtensionsPath/NewSignupPage/extension.json" );
$wgNewSignupPageToSURL = 'https://furrywiki.org.cn/wiki/FWIKI:TOS';
$wgNewSignupPagePPURL = 'https://furrywiki.org.cn/wiki/FWIKI:PIPP';

wfLoadExtension( 'NewUserMessage', "$furwikiExtensionsPath/NewUserMessage/extension.json" );

wfLoadExtension( 'Nuke', "$furwikiExtensionsPath/Nuke/extension.json" );

// O
wfLoadExtension( 'OATHAuth', "$furwikiExtensionsPath/OATHAuth/extension.json" );
/// 自 REL1_46 起 WebAuthn（安全密钥/通行密钥）已并入 OATHAuth；独立的 WebAuthn 扩展已停更，不要再加载。
/// 通行密钥无密码登录（实验性）：要求全站 HTTPS，且密钥必须通过生物识别/PIN 完成用户验证（UV）才能用于无密码登录。
$wgOATHPasswordlessLogin = true;
/// 依赖方标识/名称：留空时自动取 $wgServer 的主机名与 $wgSitename；跨子域共享通行密钥时才需显式设置为根域名。
# $wgWebAuthnRelyingPartyID = 'furrywiki.org.cn';
# $wgWebAuthnRelyingPartyName = '福瑞百科';
/// 临时禁止用户新增密钥时打开（T354701）
# $wgWebAuthnNewCredsDisabled = true;
/// 强制特定用户组启用 2FA 请用核心 $wgRestrictedGroups（REL1_47 已移除 $wgOATHRequiredForGroups / $wgOATHExclusiveRights）

wfLoadExtension( 'OAuth', "$furwikiExtensionsPath/OAuth/extension.json" );
/// Oauth 秘钥
$wgMWOAuthSecureTokenTransfer = true;
$wgOAuth2PrivateKey = "/www/wwwroot/mw-utils/FurryWiki-OauthKeys/private.key";
$wgOAuth2PublicKey = "/www/wwwroot/mw-utils/FurryWiki-OauthKeys/public.key";

wfLoadExtension( 'OrphanedTalkPages', "$furwikiExtensionsPath/OrphanedTalkPages/extension.json" );

// P
wfLoadExtension( 'PageForms', "$furwikiExtensionsPath/PageForms/extension.json" );
# PageForms 设置
$wgPageFormsMaxLocalAutocompleteValues = 500;

wfLoadExtension( 'PageImages', "$furwikiExtensionsPath/PageImages/extension.json" );
$wgPageImagesExpandOpenSearchXml = true;
$wgPageImagesAPIDefaultLicense = 'any';

wfLoadExtension( 'ParserFunctions', "$furwikiExtensionsPath/ParserFunctions/extension.json" );

wfLoadExtension( 'ParserMigration', "$furwikiExtensionsPath/ParserMigration/extension.json" );
/// 1.47 起 Parsoid 已内置于核心（wikimedia/parsoid），无需再加载 vendor 的 Parsoid 扩展入口。
/// 将 Parsoid 设为默认解析器；链接更新与界面消息解析仍使用传统解析器。
$wgUseParsoidParser = true;
$wgUseParsoidLinksUpdate = false;
$wgUseParsoidMessages = false;
/// 迁移期隔离 legacy / Parsoid 的 ParserCache，避免回退时互相污染（核心 1.47 新增，ParserMigration 建议开启）
$wgSplitParsoidParserCache = true;
/// 实验性：Parsoid 预处理时把扩展标签保留为不透明 ExtTagPFragment，修复 {{#tag:tabber}} 多层嵌套被平铺（T391624）
$wgReturnExperimentalPFragmentTypes = [ 'ExtTagPFragment' ];
/// ParserMigration 灰度：站点阅读视图默认 Parsoid（条目页/讨论页、桌面/移动全部启用）
$wgParserMigrationEnableParsoidArticlePages = true;
$wgParserMigrationEnableParsoidTalkPages = true;
$wgParserMigrationEnableParsoidMobileArticlePages = true;
$wgParserMigrationEnableParsoidMobileTalkPages = true;
$wgParserMigrationEnableParsoidPercentage = 100;
/// 禁用 ?useparsoid=1 查询参数切换，仅以用户参数设置为准
$wgParserMigrationEnableQueryString = false;
/// 所有用户（含匿名用户）默认「跟随站点设置」（0 = USERPREF_DEFAULT，即使用 Parsoid）；
/// 用户可在「参数设置 → 编辑 → 开发者工具」中主动选择始终/从不使用 Parsoid
$wgDefaultUserOptions['parsermigration-parsoid-readviews'] = 0;
/// 「使用迁移工具编辑」对比工具默认关闭，可由用户自行开启
$wgDefaultUserOptions['parsermigration'] = 0;

/// Parsoid 配置（1.47 核心配置）：useSelser 保持开启；linting 供 Linter 使用；wikitext 上限由 2MB 提至 4MB
$wgParsoidSettings = [
    'linting' => false,
    'wt2htmlLimits' => [
        'wikitextSize' => 4 * 1024 * 1024,
    ],
];

wfLoadExtension( 'PdfHandler', "$furwikiExtensionsPath/PdfHandler/extension.json" );

wfLoadExtension( 'Poem', "$furwikiExtensionsPath/Poem/extension.json" );

wfLoadExtension( 'Popups', "$furwikiExtensionsPath/Popups/extension.json" );
$wgPopupsHideOptInOnPreferencesPage = true;

// Q
wfLoadExtension( 'QQConnect', "$furwikiExtensionsPath/QQConnect/extension.json" );
require_once "$furwikiSettingsPath/QQConnectSettings.php";

// R
wfLoadExtension( 'RelatedArticles', "$furwikiExtensionsPath/RelatedArticles/extension.json" );
$wgRelatedArticlesUseCirrusSearch = true;
$wgRelatedArticlesUseCirrusSearchApiUrl = '/api.php';

wfLoadExtension( 'RegexFunctions', "$furwikiExtensionsPath/RegexFunctions/extension.json" );

wfLoadExtension( 'ReplaceText', "$furwikiExtensionsPath/ReplaceText/extension.json" );

wfLoadExtension( 'RevisionSlider', "$furwikiExtensionsPath/RevisionSlider/extension.json" );

// S
wfLoadExtension( 'SandboxLink', "$furwikiExtensionsPath/SandboxLink/extension.json" );

wfLoadExtension( 'Scribunto', "$furwikiExtensionsPath/Scribunto/extension.json" );
$wgScribuntoDefaultEngine = 'luasandbox';
$wgScribuntoUseCodeEditor = true;

wfLoadExtension( 'SecureLinkFixer', "$furwikiExtensionsPath/SecureLinkFixer/extension.json" );

wfLoadExtension( 'SemanticMediaWiki', "$furwikiExtensionsPath/SemanticMediaWiki/extension.json" );
/// SMW 语义维基配置及插件配置、调优（7.4.2-alpha，config_prefix = smwg）
/// RDF 导出命名空间：须为完整 URI；删除该行则由 SMW 按 wiki URL 自动推导（默认 null）
$smwgNamespace = 'https://furrywiki.org.cn/id/';
#$smwgEnabledFulltextSearch = true;
/// 查询结果上限（默认 10000）与单页内联查询行数上限（默认 500）
$smwgQMaxLimit = 5000;
$smwgQMaxInlineLimit = 5000;
/// 重定向等价性：字符串形式（7.x 起 legacy 整数常量 SMW_EQ_* 已废弃、8.0 移除）。
/// 旧值 1 实际等于 SMW_EQ_NONE（不把重定向视为同名等价），并非 some
$smwgQEqualitySupport = 'some';
/// 查询结果缓存：-1 = CACHE_ANYTHING（启用）；SMW 默认 CACHE_NONE 关闭。
/// 启用后需配合依赖链接存储，才能在被查询实体变更时自动失效
$smwgQueryResultCacheType = CACHE_ANYTHING;
$smwgEnabledQueryDependencyLinksStore = true;
$smwgQueryResultNonEmbeddedCacheLifetime = 600;
/// 单个查询的最大条件数（默认 16；旧值 10 会截断较复杂的 #ask）
$smwgQMaxSize = 16;
$wgDefaultUserOptions['smw-prefs-general-options-show-entity-issue-panel'] = false;

$wgExtensionFunctions[] = function() use ( &$wgGroupPermissions ) {
    unset( $wgGroupPermissions['smwadministrator'] );
    unset( $wgGroupPermissions['smwcurator'] );
};
wfLoadExtension( 'SemanticScribunto', "$furwikiExtensionsPath/SemanticScribunto/extension.json" );

wfLoadExtension( 'SemanticDrilldown', "$furwikiExtensionsPath/SemanticDrilldown/extension.json" );

wfLoadExtension( 'SemanticResultFormats', "$furwikiExtensionsPath/SemanticResultFormats/extension.json" );

wfLoadExtension( 'ShortDescription', "$furwikiExtensionsPath/ShortDescription/extension.json" );

wfLoadExtension( 'SimpleTooltip', "$furwikiExtensionsPath/SimpleTooltip/extension.json" );

wfLoadExtension( 'SpamBlacklist', "$furwikiExtensionsPath/SpamBlacklist/extension.json" );

wfLoadExtension( 'SyntaxHighlight_GeSHi', "$furwikiExtensionsPath/SyntaxHighlight_GeSHi/extension.json" );

// T
wfLoadExtension( 'TabberNeue', "$furwikiExtensionsPath/TabberNeue/extension.json" );
$wgTabberNeueEnableAnimation = true;
$wgTabberNeueUpdateLocationOnTabChange = true;

wfLoadExtension( 'TemplateData', "$furwikiExtensionsPath/TemplateData/extension.json" );

wfLoadExtension( 'TemplateSandbox', "$furwikiExtensionsPath/TemplateSandbox/extension.json" );

wfLoadExtension( 'TemplateStyles', "$furwikiExtensionsPath/TemplateStyles/extension.json" );

wfLoadExtension( 'TemplateStylesExtender', "$furwikiExtensionsPath/TemplateStylesExtender/extension.json" );

wfLoadExtension( 'TextExtracts', "$furwikiExtensionsPath/TextExtracts/extension.json" );
$wgExtractsRemoveClasses = [
    'table',
    'div',
    'figure',
    'script',
    'input',
    'style',
    'ul.gallery',
    '.mw-editsection',
    'sup.reference',
    'ol.references',
    '.error',
    '.nomobile',
    '.noprint',
    '.noexcerpt',
    '.sortkey',
    '.metadata',
    'span.coordinates',
    'span.geo-multi-punct',
    'span.geo-nondefault',
    '#coordinates',
];

wfLoadExtension( 'Thanks', "$furwikiExtensionsPath/Thanks/extension.json" );

wfLoadExtension( 'Thumbro' , "$furwikiExtensionsPath/Thumbro/extension.json" );
$wgThumbroExposeTestPage = true;
/// 修复 libvips 8.14 下视频 poster（JPEG）复用 webp 专属参数导致的报错：
/// Thumbro 的 $wgThumbroOptions 无 merge_strategy，必须整体覆盖，
/// 因此这里完整列出默认配置，仅删除 image/jpeg 块的 smart_subsample 与 effort。
$wgThumbroOptions = [
	'image/gif' => [
		'enabled' => true,
		'resize' => [ 'options' => [] ],
		'encode' => [
			[
				'encoder' => 'gif2webp',
				'when' => [ 'animated' => true, 'alpha' => true, 'underThreshold' => true ],
				'options' => [ 'mixed' => '', 'q' => '80', 'm' => '4' ],
			],
			[
				'encoder' => 'vips-webp',
				'when' => [ 'animated' => true, 'underThreshold' => true ],
				'options' => [ 'strip' => 'true', 'Q' => '90', 'smart_subsample' => 'true' ],
			],
			[
				'encoder' => 'vips-webp',
				'options' => [ 'strip' => 'true', 'Q' => '90', 'smart_subsample' => 'true' ],
			],
		],
	],
	'image/jpeg' => [
		'enabled' => true,
		'resize' => [ 'options' => [] ],
		'encode' => [
			[
				'encoder' => 'vips-webp',
				'options' => [ 'strip' => 'true', 'Q' => '80' ],
			],
		],
	],
	'image/png' => [
		'enabled' => true,
		'resize' => [ 'options' => [] ],
		'encode' => [
			[
				'encoder' => 'vips-webp',
				'options' => [ 'near_lossless' => 'true', 'Q' => '60', 'strip' => 'true' ],
			],
		],
	],
	'image/webp' => [
		'enabled' => true,
		'resize' => [ 'options' => [] ],
		'encode' => [
			[
				'encoder' => 'vips-webp',
				'when' => [ 'animated' => true ],
				'options' => [ 'strip' => 'true', 'Q' => '90', 'smart_subsample' => 'true' ],
			],
			[
				'encoder' => 'cwebp',
				'options' => [ 'q' => '80', 'm' => '6' ],
			],
			[
				'encoder' => 'vips-webp',
				'options' => [ 'strip' => 'true', 'Q' => '90', 'smart_subsample' => 'true' ],
			],
		],
	],
];

wfLoadExtension( 'TimedMediaHandler', "$furwikiExtensionsPath/TimedMediaHandler/extension.json" );
$wgFFmpegLocation = '/usr/bin/ffmpeg';
$wgMinimumVideoPlayerSize = 200;
$wgEnableTranscode = true;
$wgJobTypesExcludedFromDefaultQueue[] = 'webVideoTranscode';
$wgJobTypesExcludedFromDefaultQueue[] = 'webVideoTranscodePrioritized';
$wgTranscodeBackgroundTimeLimit = 3600 * 8;
$wgTranscodeBackgroundMemoryLimit = 2 * 1024 * 1024 * 1024; // 2GB avconv, ffmpeg2theora mmap resources so virtual memory needs to be high enough
$wgTranscodeBackgroundSizeLimit = 4 * 1024 * 1024; // 4GB
$wgFFmpegThreads = 1;
$wgTimedTextNS = 710;
$wgTimedTextForeignNamespaces = [];
$wgEnabledTranscodeSet = [
    '160p.webm' => false,
    '240p.webm' => false,
    '360p.webm' => true,
    '480p.webm' => true,
    '720p.webm' => true,
    '1080p.webm' => true,
];
$wgEnabledAudioTranscodeSet = [
    'ogg' => true,    // ogg+vorbis
    'opus' => false,  // ogg+opus
    'mp3' => true,    // raw mp3
    'm4a' => true,    // mp4+aac (mp4a.40.5)
];
// If mp4 source assets can be ingested:
$wgTmhEnableMp4Uploads = true;

wfLoadExtension( 'TitleBlacklist', "$furwikiExtensionsPath/TitleBlacklist/extension.json" );

wfLoadExtension( 'TwoColConflict', "$furwikiExtensionsPath/TwoColConflict/extension.json" );

// U
wfLoadExtension( 'UploadsLink', "$furwikiExtensionsPath/UploadsLink/extension.json" );

wfLoadExtension( 'UploadWizard', "$furwikiExtensionsPath/UploadWizard/extension.json" );
$wgUploadWizardConfig['uwLanguages'] = [
    'zh-hans' => '简体中文',
    'zh-hant' => '繁体中文',
    'en'      => 'English',
    'ja'      => '日本語',
];

// V
wfLoadExtension( 'VEForAll', "$furwikiExtensionsPath/VEForAll/extension.json" );

wfLoadExtension( 'VisualEditor', "$furwikiExtensionsPath/VisualEditor/extension.json" );
$wgVisualEditorEnableBetaFeature = true;
$wgVisualEditorTabPosition = 'before';
$wgVisualEditorAvailableNamespaces = [
    'File' => false,
    'Extra' => true,
    'Project' => true,
    'Help' => true,
    'Draft' => true,
    'Fanmade' => true,
    'Talk' => true,
    'Category' => false,
];
$wgVisualEditorDisableForAnons = true;

// W
wfLoadExtension( 'Widgets', "$furwikiExtensionsPath/Widgets/extension.json" );

wfLoadExtension( 'WikiEditor', "$furwikiExtensionsPath/WikiEditor/extension.json" );
// 启用WikiEditor扩展提供的Beta工具栏（新版编辑工具栏），提升编辑体验
$wgDefaultUserOptions['usebetatoolbar'] = 1; // user option provided by WikiEditor extension
