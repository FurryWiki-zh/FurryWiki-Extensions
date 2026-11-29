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
$wgCheckUserEnableSpecialInvestigate = true;

wfLoadExtension( 'CirrusSearch', "$furwikiExtensionsPath/CirrusSearch/extension.json" );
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
$wgDiscussionToolsEnable = true;
$wgDiscussionToolsEnablePermalinksBackend = true;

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

wfLoadExtension( 'Interwiki', "$furwikiExtensionsPath/Interwiki/extension.json" );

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
$wgPageFormsRedLinksCheckOnlyLocalProps = true;

wfLoadExtension( 'PageImages', "$furwikiExtensionsPath/PageImages/extension.json" );
$wgPageImagesExpandOpenSearchXml = true;
$wgPageImagesAPIDefaultLicense = 'any';

wfLoadExtension( 'ParserFunctions', "$furwikiExtensionsPath/ParserFunctions/extension.json" );

wfLoadExtension( 'ParserMigration', "$furwikiExtensionsPath/ParserMigration/extension.json" );
/// ParserMigration：提供传统解析器与 Parsoid 解析器的切换功能
/// 站点默认全站（条目页与讨论页）均使用传统解析器渲染
$wgParserMigrationEnableParsoidArticlePages = false;
$wgParserMigrationEnableParsoidDiscussionTools = false;
/// 禁用 ?useparsoid=1 查询参数切换，仅允许用户在参数设置中明确选择启用 Parsoid 后才使用 Parsoid 渲染
$wgParserMigrationEnableQueryString = false;
/// 所有用户（含匿名用户）默认跟随站点设置，即使用传统解析器；
/// 用户可在「参数设置 → 编辑 → 开发者工具」中主动选择始终使用 Parsoid
$wgDefaultUserOptions['parsermigration-parsoid-readviews'] = 0;
/// 「使用迁移工具编辑」对比工具默认关闭，可由用户自行开启
$wgDefaultUserOptions['parsermigration'] = 0;

/// 为了使linter工作，使Parsoid作为扩展加载，添加接入点
wfLoadExtension( 'Parsoid', "$IP/vendor/wikimedia/parsoid/extension.json" );
$wgParsoidSettings = [
    'useSelser' => true,
    'linting' => true,
];
$wgVisualEditorParsoidAutoConfig = false; #(for Linter, to make work)
$wgVirtualRestConfig = [
	'paths' => [],
	'modules' => [
		'parsoid' => [
			'url' => 'https://youshou.wiki/rest.php',
			'domain' => 'youshou.wiki',
			'forwardCookies' => true,
			'restbaseCompat' => false,
			'timeout' => 30,
		],
	],
	'global' => [
		'timeout' => 360,
		'forwardCookies' => false,
		'HTTPProxy' => null,
	],
];

wfLoadExtension( 'PdfHandler', "$furwikiExtensionsPath/PdfHandler/extension.json" );

wfLoadExtension( 'PinyinSort', "$furwikiExtensionsPath/PinyinSort/extension.json" );
/// 拼音分类
$wgCategoryCollation = 'pinyin-noprefix';

wfLoadExtension( 'Poem', "$furwikiExtensionsPath/Poem/extension.json" );

wfLoadExtension( 'Popups', "$furwikiExtensionsPath/Popups/extension.json" );
$wgPopupsHideOptInOnPreferencesPage = true;
$wgPopupsReferencePreviewsBetaFeature = false;

// Q
wfLoadExtension( 'QQConnect', "$furwikiExtensionsPath/QQConnect/extension.json" );
require_once "$furwikiSettingsPath/QQConnectSettings.php";

// R
wfLoadExtension( 'RelatedArticles', "$furwikiExtensionsPath/RelatedArticles/extension.json" );
$wgRelatedArticlesUseCirrusSearch = true;
$wgRelatedArticlesUseCirrusSearchApiUrl = '/api.php';

wfLoadExtension( 'Renameuser', "$furwikiExtensionsPath/Renameuser/extension.json" );

wfLoadExtension( 'RegexFunctions', "$furwikiExtensionsPath/RegexFunctions/extension.json" );

wfLoadExtension( 'ReplaceText', "$furwikiExtensionsPath/ReplaceText/extension.json" );

wfLoadExtension( 'RevisionSlider', "$furwikiExtensionsPath/RevisionSlider/extension.json" );

// S
wfLoadExtension( 'SandboxLink', "$furwikiExtensionsPath/SandboxLink/extension.json" );

wfLoadExtension( 'Scribunto', "$furwikiExtensionsPath/Scribunto/extension.json" );
$wgScribuntoDefaultEngine = 'luasandbox';
$wgScribuntoUseGeSHi = true;
$wgScribuntoUseCodeEditor = true;

wfLoadExtension( 'SecureLinkFixer', "$furwikiExtensionsPath/SecureLinkFixer/extension.json" );

wfLoadExtension( 'SemanticMediaWiki', "$furwikiExtensionsPath/SemanticMediaWiki/extension.json" );
$smwgNamespace = '.furrywiki.org.cn';
/// SMW语义维基配置及插件配置、调优
#$smwgEnabledFulltextSearch = true;
$smwgQMaxLimit = 5000;
$smwgQEqualitySupport = 1;
$smwgQueryResultCacheType = -1;
$smwgQMaxSize = 10;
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
// If mp3 source assets can be ingested:
$wgTmhEnableMp3Uploads = true;
// If mp4 source assets can be ingested:
$wgTmhEnableMp4Uploads = true;
// If you use ffmpeg 2, it can be set to true
$wgUseFFmpeg2 = false;

wfLoadExtension( 'TitleBlacklist', "$furwikiExtensionsPath/TitleBlacklist/extension.json" );

wfLoadExtension( 'TwoColConflict', "$furwikiExtensionsPath/TwoColConflict/extension.json" );
$wgTwoColConflictUseInline = false;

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
$wgVisualEditorEnableDiffPageBetaFeature = true;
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
$wgVisualEditorSerializationCacheTimeout = 30;

// W
wfLoadExtension( 'Widgets', "$furwikiExtensionsPath/Widgets/extension.json" );

wfLoadExtension( 'WikiEditor', "$furwikiExtensionsPath/WikiEditor/extension.json" );
// 启用WikiEditor扩展提供的Beta工具栏（新版编辑工具栏），提升编辑体验
$wgDefaultUserOptions['usebetatoolbar'] = 1; // user option provided by WikiEditor extension
