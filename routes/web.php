<?php

use Illuminate\Support\Facades\Route;

// ─── Pages ──────────────────────────────────────────────────────
Route::get('/about', [App\Http\Controllers\PageController::class, 'about'])->name('pages.about');
Route::get('/services', [App\Http\Controllers\PageController::class, 'services'])->name('pages.services');
Route::get('/projects', [App\Http\Controllers\ProjectsController::class, 'index'])->name('pages.projects');
Route::get('/projects/{project:slug}', [App\Http\Controllers\ProjectsController::class, 'show'])->name('pages.projects.show');
Route::get('/case-studies', [App\Http\Controllers\PageController::class, 'caseStudies'])->name('pages.case-studies');
Route::get('/case-studies/{caseStudy:slug}', [App\Http\Controllers\PageController::class, 'caseStudyShow'])->name('pages.case-study-show');
Route::redirect('/pricing', '/internet#pricing')->name('pages.pricing');
Route::get('/team', [App\Http\Controllers\PageController::class, 'team'])->name('pages.team');
Route::get('/faq', [App\Http\Controllers\PageController::class, 'faq'])->name('pages.faq');
Route::get('/gallery', [App\Http\Controllers\PageController::class, 'gallery'])->name('pages.gallery');
Route::get('/blogs', [App\Http\Controllers\PageController::class, 'blogs'])->name('pages.blogs');
Route::get('/blogs/{slug}', [App\Http\Controllers\PageController::class, 'blogShow'])->name('pages.blog-show');
Route::get('/our-locations', [App\Http\Controllers\PageController::class, 'ourLocations'])->name('pages.our-locations');
Route::get('/privacy-policy', [App\Http\Controllers\PageController::class, 'privacyPolicy'])->name('pages.privacy-policy');
Route::get('/terms-conditions', [App\Http\Controllers\PageController::class, 'termsConditions'])->name('pages.terms-conditions');
Route::get('/refund-policy', [App\Http\Controllers\PageController::class, 'refundPolicy'])->name('pages.refund-policy');

// ─── Home & Contact ─────────────────────────────────────────────
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/contact', [App\Http\Controllers\ContactController::class, 'index'])->name('contact');
Route::post('/contact', [App\Http\Controllers\ContactController::class, 'store'])->name('contact.submit');

// ─── Admin Panel ────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [App\Http\Controllers\AdminAuthController::class, 'showLogin'])->name('login');
    Route::get('/', [App\Http\Controllers\AdminController::class, 'dashboardView'])->name('dashboard-view');
    Route::get('/queries', [App\Http\Controllers\AdminController::class, 'queriesView'])->name('queries');
    Route::get('/categories', [App\Http\Controllers\AdminController::class, 'categoryView'])->name('categories');
    Route::get('/projects', [App\Http\Controllers\ProjectsController::class, 'adminView'])->name('projects');
    Route::get('/portfolio', [App\Http\Controllers\PortfolioController::class, 'adminView'])->name('portfolio');
    Route::get('/services', [App\Http\Controllers\AdminController::class, 'serviceView'])->name('services');
    Route::get('/case-studies', [App\Http\Controllers\AdminController::class, 'caseStudyView'])->name('case-studies');
    Route::get('/team', [App\Http\Controllers\AdminController::class, 'teamView'])->name('team');
    Route::get('/hero-slides', [App\Http\Controllers\AdminController::class, 'heroSlideView'])->name('hero-slides');
    Route::get('/gallery', [App\Http\Controllers\AdminController::class, 'galleryView'])->name('gallery');
    Route::get('/icons', [App\Http\Controllers\AdminController::class, 'iconView'])->name('icons');
    Route::get('/blogs', [App\Http\Controllers\AdminController::class, 'blogView'])->name('blogs');
    Route::get('/pricing-plans', [App\Http\Controllers\AdminController::class, 'pricingView'])->name('pricing-plans');
    Route::get('/internet-hero-slides', [App\Http\Controllers\AdminController::class, 'internetHeroSlideView'])->name('internet-hero-slides');
    Route::get('/coverage', [App\Http\Controllers\AdminController::class, 'coverageView'])->name('coverage');
    Route::get('/media-servers', [App\Http\Controllers\AdminController::class, 'mediaServerView'])->name('media-servers');
    Route::get('/domain-hosting-plans', [App\Http\Controllers\AdminController::class, 'domainHostingPlanView'])->name('domain-hosting-plans');
    Route::get('/footer', [App\Http\Controllers\AdminController::class, 'footerView'])->name('footer');
    Route::get('/locations', [App\Http\Controllers\AdminController::class, 'locationView'])->name('locations');
    Route::get('/faqs', [App\Http\Controllers\AdminController::class, 'faqView'])->name('faqs');
    Route::get('/testimonials', [App\Http\Controllers\AdminController::class, 'testimonialView'])->name('testimonials');
    Route::get('/marquee', [App\Http\Controllers\AdminController::class, 'marqueeView'])->name('marquee');
    Route::get('/admin-users', [App\Http\Controllers\AdminUserController::class, 'view'])->name('admin-users');
});
Route::get('/api/admin/portfolios', [App\Http\Controllers\PortfolioController::class, 'adminGateway']);
Route::get('/api/admin/project-categories', [App\Http\Controllers\AdminController::class, 'projectCategoryApiGateway']);
Route::get('/api/admin/projects', [App\Http\Controllers\ProjectsController::class, 'adminGateway']);
Route::get('/api/admin/categories', [App\Http\Controllers\AdminController::class, 'categoryApiGateway']);
Route::get('/api/admin/services', [App\Http\Controllers\AdminController::class, 'serviceApiGateway']);
Route::get('/api/admin/case-studies', [App\Http\Controllers\AdminController::class, 'caseStudyApiGateway']);
Route::get('/api/admin/team', [App\Http\Controllers\AdminController::class, 'teamApiGateway']);
Route::get('/api/admin/hero-slides', [App\Http\Controllers\AdminController::class, 'heroSlideApiGateway']);
Route::get('/api/admin/gallery', [App\Http\Controllers\AdminController::class, 'galleryApiGateway']);
Route::get('/api/admin/icons', [App\Http\Controllers\AdminController::class, 'iconApiGateway']);
Route::get('/api/admin/blogs', [App\Http\Controllers\AdminController::class, 'blogApiGateway']);
Route::get('/api/admin/pricing-plans', [App\Http\Controllers\AdminController::class, 'pricingApiGateway']);
Route::get('/api/admin/internet-hero-slides', [App\Http\Controllers\AdminController::class, 'internetHeroSlideApiGateway']);
Route::get('/api/admin/coverage', [App\Http\Controllers\AdminController::class, 'coverageApiGateway']);
Route::get('/api/admin/media-servers', [App\Http\Controllers\AdminController::class, 'mediaServerApiGateway']);
Route::get('/api/admin/domain-hosting-plans', [App\Http\Controllers\AdminController::class, 'domainHostingPlanApiGateway']);
Route::get('/api/admin/footer', [App\Http\Controllers\AdminController::class, 'footerApiGateway']);
Route::get('/api/admin/locations', [App\Http\Controllers\AdminController::class, 'locationApiGateway']);
Route::get('/api/admin/faqs', [App\Http\Controllers\AdminController::class, 'faqApiGateway']);
Route::get('/api/admin/testimonials', [App\Http\Controllers\AdminController::class, 'testimonialApiGateway']);
Route::get('/api/admin/marquee', [App\Http\Controllers\AdminController::class, 'marqueeApiGateway']);
Route::get('/industries', [App\Http\Controllers\IndustriesController::class, 'index'])->name('industries');
Route::prefix('industries')->name('industries.')->group(function () {
    Route::get('/it-for-agriculture', [App\Http\Controllers\IndustriesController::class, 'agriculture'])->name('agriculture');
    Route::get('/it-support-for-professional-services', [App\Http\Controllers\IndustriesController::class, 'professionalServices'])->name('professional-services');
    Route::get('/it-for-transportation', [App\Http\Controllers\IndustriesController::class, 'transportation'])->name('transportation');
    Route::get('/it-support-for-aged-care', [App\Http\Controllers\IndustriesController::class, 'agedCare'])->name('aged-care');
    Route::get('/it-support-for-medical', [App\Http\Controllers\IndustriesController::class, 'medical'])->name('medical');
    Route::get('/it-support-for-veterinary', [App\Http\Controllers\IndustriesController::class, 'veterinary'])->name('veterinary');
    Route::get('/it-support-for-real-estate', [App\Http\Controllers\IndustriesController::class, 'realEstate'])->name('real-estate');
    Route::get('/it-support-for-engineering', [App\Http\Controllers\IndustriesController::class, 'engineering'])->name('engineering');
    Route::get('/it-support-for-accountants', [App\Http\Controllers\IndustriesController::class, 'accountants'])->name('accountants');
    Route::get('/it-support-for-construction', [App\Http\Controllers\IndustriesController::class, 'construction'])->name('construction');
    Route::get('/it-support-for-non-profit', [App\Http\Controllers\IndustriesController::class, 'nonProfit'])->name('non-profit');
});

// ─── IT Support ─────────────────────────────────────────────────
Route::get('/it-support', [App\Http\Controllers\ItSupportController::class, 'index'])->name('it-support');
Route::prefix('it-support')->name('it-support.')->group(function () {
    Route::get('/cyber-security', [App\Http\Controllers\ItSupportController::class, 'cyberSecurity'])->name('cyber-security');
    Route::get('/cyber-security/cloud-and-network-security', [App\Http\Controllers\ItSupportController::class, 'csCloudNetwork'])->name('cs-cloud-network');
    Route::get('/cyber-security/endpoint-security', [App\Http\Controllers\ItSupportController::class, 'csEndpoint'])->name('cs-endpoint');
    Route::get('/cyber-security/essential-eight', [App\Http\Controllers\ItSupportController::class, 'csEssentialEight'])->name('cs-essential-eight');
    Route::get('/cyber-security/incident-response', [App\Http\Controllers\ItSupportController::class, 'csIncidentResponse'])->name('cs-incident-response');
    Route::get('/cyber-security/security-awareness-training', [App\Http\Controllers\ItSupportController::class, 'csSecurityAwareness'])->name('cs-security-awareness');
    Route::get('/cyber-security/zero-trust-framework', [App\Http\Controllers\ItSupportController::class, 'csZeroTrust'])->name('cs-zero-trust');
    Route::get('/device-repair', [App\Http\Controllers\ItSupportController::class, 'deviceRepair'])->name('device-repair');
    Route::get('/managed-it', [App\Http\Controllers\ItSupportController::class, 'managedIt'])->name('managed-it');
    Route::get('/servers-and-networking', [App\Http\Controllers\ItSupportController::class, 'serversNetworking'])->name('servers-networking');

    // Managed IT sub-pages
    Route::get('/managed-it/managed-it-services', [App\Http\Controllers\ItSupportController::class, 'miManagedItServices'])->name('mi-managed-it-services');
    Route::get('/managed-it/procurement', [App\Http\Controllers\ItSupportController::class, 'miProcurement'])->name('mi-procurement');
    Route::get('/managed-it/help-desk-support', [App\Http\Controllers\ItSupportController::class, 'miHelpDeskSupport'])->name('mi-help-desk-support');
    Route::get('/managed-it/data-management', [App\Http\Controllers\ItSupportController::class, 'miDataManagement'])->name('mi-data-management');
    Route::get('/managed-it/it-consulting', [App\Http\Controllers\ItSupportController::class, 'miItConsulting'])->name('mi-it-consulting');
    Route::get('/managed-it/it-outsourcing', [App\Http\Controllers\ItSupportController::class, 'miItOutsourcing'])->name('mi-it-outsourcing');

    // Servers + Networking sub-pages
    Route::get('/servers-and-networking/network-consulting-and-design', [App\Http\Controllers\ItSupportController::class, 'snNetworkConsultingDesign'])->name('sn-network-consulting-design');
    Route::get('/servers-and-networking/network-installation', [App\Http\Controllers\ItSupportController::class, 'snNetworkInstallation'])->name('sn-network-installation');
    Route::get('/servers-and-networking/wifi-networking', [App\Http\Controllers\ItSupportController::class, 'snWifiNetworking'])->name('sn-wifi-networking');
    Route::get('/servers-and-networking/network-security', [App\Http\Controllers\ItSupportController::class, 'snNetworkSecurity'])->name('sn-network-security');
    Route::get('/servers-and-networking/vpn-solutions', [App\Http\Controllers\ItSupportController::class, 'snVpnSolutions'])->name('sn-vpn-solutions');
    Route::get('/servers-and-networking/windows-server', [App\Http\Controllers\ItSupportController::class, 'snWindowsServer'])->name('sn-windows-server');

    // Device Repair sub-pages
    Route::get('/device-repair/virus-and-malware-removal', [App\Http\Controllers\ItSupportController::class, 'drVirusMalwareRemoval'])->name('dr-virus-malware-removal');
    Route::get('/device-repair/data-recovery', [App\Http\Controllers\ItSupportController::class, 'drDataRecovery'])->name('dr-data-recovery');
    Route::get('/device-repair/upgrades', [App\Http\Controllers\ItSupportController::class, 'drUpgrades'])->name('dr-upgrades');
    Route::get('/device-repair/pc-and-laptop-repairs', [App\Http\Controllers\ItSupportController::class, 'drPcLaptopRepairs'])->name('dr-pc-laptop-repairs');
});

// ─── Voice ──────────────────────────────────────────────────────
Route::get('/voice', [App\Http\Controllers\VoiceController::class, 'index'])->name('voice');
Route::prefix('voice')->name('voice.')->group(function () {
    Route::get('/phone-systems/small-business', [App\Http\Controllers\VoiceController::class, 'psSmallBusiness'])->name('ps-small-business');
    Route::get('/phone-systems/medium-business', [App\Http\Controllers\VoiceController::class, 'psMediumBusiness'])->name('ps-medium-business');
    Route::get('/phone-systems/enterprise-business', [App\Http\Controllers\VoiceController::class, 'psEnterpriseBusiness'])->name('ps-enterprise-business');
    Route::get('/brands', [App\Http\Controllers\VoiceController::class, 'brands'])->name('brands');
    Route::get('/brands/avaya', [App\Http\Controllers\VoiceController::class, 'brandAvaya'])->name('brand-avaya');
    Route::get('/brands/grandstream', [App\Http\Controllers\VoiceController::class, 'brandGrandstream'])->name('brand-grandstream');
    Route::get('/brands/lg-ipecs', [App\Http\Controllers\VoiceController::class, 'brandLgIpecs'])->name('brand-lg-ipecs');
    Route::get('/brands/vodia', [App\Http\Controllers\VoiceController::class, 'brandVodia'])->name('brand-vodia');
    Route::get('/features/conferencing-solutions', [App\Http\Controllers\VoiceController::class, 'featureConferencing'])->name('feature-conferencing');
    Route::get('/features/hold-music', [App\Http\Controllers\VoiceController::class, 'featureHoldMusic'])->name('feature-hold-music');
    Route::get('/features/microsoft-teams', [App\Http\Controllers\VoiceController::class, 'featureMicrosoftTeams'])->name('feature-microsoft-teams');
    Route::get('/features/more-features', [App\Http\Controllers\VoiceController::class, 'featureMoreFeatures'])->name('feature-more-features');
    Route::get('/features/unified-comms', [App\Http\Controllers\VoiceController::class, 'featureUnifiedComms'])->name('feature-unified-comms');
    Route::get('/hardware/celfi-4g-repeater', [App\Http\Controllers\VoiceController::class, 'hardwareCelFi'])->name('hardware-celfi');
    Route::get('/hardware/cordless-phones', [App\Http\Controllers\VoiceController::class, 'hardwareCordless'])->name('hardware-cordless');
    Route::get('/hardware/headsets', [App\Http\Controllers\VoiceController::class, 'hardwareHeadsets'])->name('hardware-headsets');
});

// ─── Internet ───────────────────────────────────────────────────
Route::get('/internet', [App\Http\Controllers\InternetController::class, 'index'])->name('internet');
Route::get('/bct-internet', [App\Http\Controllers\InternetController::class, 'bctInternet'])->name('bct-internet');
Route::prefix('internet')->name('internet.')->group(function () {
    Route::get('/coverage', [App\Http\Controllers\InternetController::class, 'coverage'])->name('coverage');
    Route::get('/media', [App\Http\Controllers\InternetController::class, 'media'])->name('media');
    Route::get('/4g-5g-internet', [App\Http\Controllers\InternetController::class, 'fourFiveG'])->name('4g-5g');
    Route::get('/cel-fi', [App\Http\Controllers\InternetController::class, 'celFi'])->name('cel-fi');
    Route::get('/starlink', [App\Http\Controllers\InternetController::class, 'starlink'])->name('starlink');
    Route::get('/nbn', [App\Http\Controllers\InternetController::class, 'nbn'])->name('nbn');
    Route::get('/nbn/business', [App\Http\Controllers\InternetController::class, 'nbnBusiness'])->name('nbn-business');
    Route::get('/nbn/enterprise-fibre', [App\Http\Controllers\InternetController::class, 'nbnEnterpriseFibre'])->name('nbn-enterprise-fibre');
    Route::get('/nbn/free-fibre-upgrade', [App\Http\Controllers\InternetController::class, 'nbnFreeFibreUpgrade'])->name('nbn-free-fibre-upgrade');
    Route::get('/nbn/fixed-wireless', [App\Http\Controllers\InternetController::class, 'nbnFixedWireless'])->name('nbn-fixed-wireless');
    Route::get('/nbn/home-small-business', [App\Http\Controllers\InternetController::class, 'nbnHomeSmall'])->name('nbn-home-small');
    Route::get('/nbn/order', [App\Http\Controllers\InternetController::class, 'nbnOrder'])->name('nbn-order');
    Route::get('/nbn/sky-muster', [App\Http\Controllers\InternetController::class, 'nbnSkyMuster'])->name('nbn-sky-muster');
});

// ─── Cloud ──────────────────────────────────────────────────────
Route::get('/cloud', [App\Http\Controllers\CloudController::class, 'index'])->name('cloud');
Route::prefix('cloud')->name('cloud.')->group(function () {
    Route::get('/services', [App\Http\Controllers\CloudController::class, 'services'])->name('services');
    Route::get('/services/email-signature', [App\Http\Controllers\CloudController::class, 'serviceEmailSignature'])->name('service-email-signature');
    Route::get('/services/modern-workplace', [App\Http\Controllers\CloudController::class, 'serviceModernWorkplace'])->name('service-modern-workplace');
    Route::get('/microsoft-solutions', [App\Http\Controllers\CloudController::class, 'microsoftSolutions'])->name('microsoft-solutions');
    Route::get('/microsoft-solutions/azure', [App\Http\Controllers\CloudController::class, 'msAzure'])->name('ms-azure');
    Route::get('/microsoft-solutions/conditional-access', [App\Http\Controllers\CloudController::class, 'msConditionalAccess'])->name('ms-conditional-access');
    Route::get('/microsoft-solutions/copilot', [App\Http\Controllers\CloudController::class, 'msCopilot'])->name('ms-copilot');
    Route::get('/microsoft-solutions/defender', [App\Http\Controllers\CloudController::class, 'msDefender'])->name('ms-defender');
    Route::get('/microsoft-solutions/entra-id', [App\Http\Controllers\CloudController::class, 'msEntraId'])->name('ms-entra-id');
    Route::get('/microsoft-solutions/exchange-online', [App\Http\Controllers\CloudController::class, 'msExchangeOnline'])->name('ms-exchange-online');
    Route::get('/microsoft-solutions/intune', [App\Http\Controllers\CloudController::class, 'msIntune'])->name('ms-intune');
    Route::get('/microsoft-solutions/microsoft-365', [App\Http\Controllers\CloudController::class, 'msMicrosoft365'])->name('ms-microsoft-365');
    Route::get('/microsoft-solutions/onedrive', [App\Http\Controllers\CloudController::class, 'msOneDrive'])->name('ms-onedrive');
    Route::get('/microsoft-solutions/sharepoint', [App\Http\Controllers\CloudController::class, 'msSharePoint'])->name('ms-sharepoint');
    Route::get('/microsoft-solutions/teams', [App\Http\Controllers\CloudController::class, 'msTeams'])->name('ms-teams');
    Route::get('/microsoft-solutions/windows-365', [App\Http\Controllers\CloudController::class, 'msWindows365'])->name('ms-windows-365');
    Route::get('/cyber-security', [App\Http\Controllers\CloudController::class, 'cyberSecurity'])->name('cyber-security');
    Route::get('/cyber-security/backup-recovery', [App\Http\Controllers\CloudController::class, 'csBackupRecovery'])->name('cs-backup-recovery');
    Route::get('/cyber-security/disp', [App\Http\Controllers\CloudController::class, 'csDisp'])->name('cs-disp');
    Route::get('/cyber-security/essential-eight', [App\Http\Controllers\CloudController::class, 'csEssentialEight'])->name('cs-essential-eight');
    Route::get('/cyber-security/m365-security', [App\Http\Controllers\CloudController::class, 'csM365Security'])->name('cs-m365-security');
    Route::get('/cyber-security/secure-score', [App\Http\Controllers\CloudController::class, 'csSecureScore'])->name('cs-secure-score');
});

// ─── Web ────────────────────────────────────────────────────────
Route::get('/web', [App\Http\Controllers\WebController::class, 'index'])->name('web');
Route::prefix('web')->name('web.')->group(function () {
    Route::get('/development', [App\Http\Controllers\WebController::class, 'development'])->name('development');
    Route::get('/ecommerce', [App\Http\Controllers\WebController::class, 'ecommerce'])->name('ecommerce');
    Route::get('/domain-hosting', [App\Http\Controllers\WebController::class, 'hosting'])->name('domain-hosting');
    Route::get('/portfolio', [App\Http\Controllers\PortfolioController::class, 'index'])->name('portfolio');
    Route::get('/seo', [App\Http\Controllers\WebController::class, 'seo'])->name('seo');
});

Route::fallback(function () {
    return response()->view('pages.404', [], 404);
});
