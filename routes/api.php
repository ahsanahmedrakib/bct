<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProjectsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| JWT-protected admin endpoints. Authentication is handled through
| tymon/jwt-auth using the `admin` guard defined in config/auth.php.
|
*/

Route::prefix('admin')->name('admin.')->group(function () {
    Route::post('login', [AdminAuthController::class, 'login'])->name('login.api');

    // The refresh endpoint must NOT be behind auth:admin — refreshing an
    // already-expired token requires the request to reach the controller
    // without the middleware rejecting it as unauthenticated.
    Route::post('refresh', [AdminAuthController::class, 'refresh'])->name('refresh');

    Route::middleware('auth:admin')->group(function () {
        Route::get('session', [AdminAuthController::class, 'session'])->name('session');
        Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::get('admin-users', [AdminUserController::class, 'index'])->name('admin-users.index');
        Route::get('admin-users/{admin}', [AdminUserController::class, 'show'])->name('admin-users.show');
        Route::post('admin-users', [AdminUserController::class, 'store'])->name('admin-users.store');
        Route::post('admin-users/{admin}', [AdminUserController::class, 'update'])->name('admin-users.update');
        Route::delete('admin-users/{admin}', [AdminUserController::class, 'destroy'])->middleware('superadmin')->name('admin-users.destroy');

        Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::post('reorder', [AdminController::class, 'reorder'])->name('reorder');
        Route::get('messages', [AdminController::class, 'index'])->name('messages');
        Route::get('messages/{message}', [AdminController::class, 'show'])->name('messages.show');
        Route::patch('messages/{message}/read', [AdminController::class, 'markRead'])->name('messages.read');
        Route::patch('messages/{message}/unread', [AdminController::class, 'markUnread'])->name('messages.unread');
        Route::delete('messages/{message}', [AdminController::class, 'destroy'])->middleware('superadmin')->name('messages.destroy');

        Route::get('portfolios/{portfolio}', [PortfolioController::class, 'adminShow'])->name('portfolios.show');
        Route::post('portfolios', [PortfolioController::class, 'adminStore'])->name('portfolios.store');
        Route::post('portfolios/{portfolio}', [PortfolioController::class, 'adminUpdate'])->name('portfolios.update');
        Route::delete('portfolios/{portfolio}', [PortfolioController::class, 'adminDestroy'])->middleware('superadmin')->name('portfolios.destroy');

        Route::get('services/{service}', [AdminController::class, 'serviceShow'])->name('services.show');
        Route::post('services', [AdminController::class, 'serviceStore'])->name('services.store');
        Route::post('services/{service}', [AdminController::class, 'serviceUpdate'])->name('services.update');
        Route::delete('services/{service}', [AdminController::class, 'serviceDestroy'])->middleware('superadmin')->name('services.destroy');

        Route::get('case-studies/{caseStudy}', [AdminController::class, 'caseStudyShow'])->name('case-studies.show');
        Route::post('case-studies', [AdminController::class, 'caseStudyStore'])->name('case-studies.store');
        Route::post('case-studies/{caseStudy}', [AdminController::class, 'caseStudyUpdate'])->name('case-studies.update');
        Route::delete('case-studies/{caseStudy}', [AdminController::class, 'caseStudyDestroy'])->middleware('superadmin')->name('case-studies.destroy');

        Route::get('categories/options', [AdminController::class, 'categoryOptions'])->name('categories.options');
        Route::post('categories', [AdminController::class, 'categoryStore'])->name('categories.store');
        Route::get('categories/{category}', [AdminController::class, 'categoryShow'])->name('categories.show');
        Route::post('categories/{category}', [AdminController::class, 'categoryUpdate'])->name('categories.update');
        Route::delete('categories/{category}', [AdminController::class, 'categoryDestroy'])->middleware('superadmin')->name('categories.destroy');

        Route::get('project-categories/options', [AdminController::class, 'projectCategoryOptions'])->name('project-categories.options');
        Route::get('project-categories/{projectCategory}', [AdminController::class, 'projectCategoryShow'])->name('project-categories.show');
        Route::post('project-categories', [AdminController::class, 'projectCategoryStore'])->name('project-categories.store');
        Route::post('project-categories/{projectCategory}', [AdminController::class, 'projectCategoryUpdate'])->name('project-categories.update');
        Route::delete('project-categories/{projectCategory}', [AdminController::class, 'projectCategoryDestroy'])->middleware('superadmin')->name('project-categories.destroy');

        Route::get('projects/{project}', [ProjectsController::class, 'adminShow'])->name('projects.show');
        Route::post('projects', [ProjectsController::class, 'adminStore'])->name('projects.store');
        Route::post('projects/{project}', [ProjectsController::class, 'adminUpdate'])->name('projects.update');
        Route::delete('projects/{project}', [ProjectsController::class, 'adminDestroy'])->middleware('superadmin')->name('projects.destroy');

        Route::get('team/{teamMember}', [AdminController::class, 'teamShow'])->name('team.show');
        Route::post('team', [AdminController::class, 'teamStore'])->name('team.store');
        Route::post('team/{teamMember}', [AdminController::class, 'teamUpdate'])->name('team.update');
        Route::delete('team/{teamMember}', [AdminController::class, 'teamDestroy'])->middleware('superadmin')->name('team.destroy');

        Route::get('hero-slides/{heroSlide}', [AdminController::class, 'heroSlideShow'])->name('hero-slides.show');
        Route::post('hero-slides', [AdminController::class, 'heroSlideStore'])->name('hero-slides.store');
        Route::post('hero-slides/{heroSlide}', [AdminController::class, 'heroSlideUpdate'])->name('hero-slides.update');
        Route::delete('hero-slides/{heroSlide}', [AdminController::class, 'heroSlideDestroy'])->middleware('superadmin')->name('hero-slides.destroy');

        Route::get('gallery/{galleryImage}', [AdminController::class, 'galleryShow'])->name('gallery.show');
        Route::post('gallery', [AdminController::class, 'galleryStore'])->name('gallery.store');
        Route::post('gallery/{galleryImage}', [AdminController::class, 'galleryUpdate'])->name('gallery.update');
        Route::delete('gallery/{galleryImage}', [AdminController::class, 'galleryDestroy'])->middleware('superadmin')->name('gallery.destroy');

        Route::get('icons/options', [AdminController::class, 'iconOptions'])->name('icons.options');
        Route::get('icons/{icon}', [AdminController::class, 'iconShow'])->name('icons.show');
        Route::post('icons', [AdminController::class, 'iconStore'])->name('icons.store');
        Route::post('icons/{icon}', [AdminController::class, 'iconUpdate'])->name('icons.update');
        Route::delete('icons/{icon}', [AdminController::class, 'iconDestroy'])->middleware('superadmin')->name('icons.destroy');

        Route::get('blogs/{blogPost}', [AdminController::class, 'blogShow'])->name('blogs.show');
        Route::post('blogs', [AdminController::class, 'blogStore'])->name('blogs.store');
        Route::post('blogs/{blogPost}', [AdminController::class, 'blogUpdate'])->name('blogs.update');
        Route::delete('blogs/{blogPost}', [AdminController::class, 'blogDestroy'])->middleware('superadmin')->name('blogs.destroy');

        Route::get('pricing-plans/{pricingPlan}', [AdminController::class, 'pricingShow'])->name('pricing-plans.show');
        Route::post('pricing-plans', [AdminController::class, 'pricingStore'])->name('pricing-plans.store');
        Route::post('pricing-plans/{pricingPlan}', [AdminController::class, 'pricingUpdate'])->name('pricing-plans.update');
        Route::delete('pricing-plans/{pricingPlan}', [AdminController::class, 'pricingDestroy'])->middleware('superadmin')->name('pricing-plans.destroy');

        Route::get('coverage/{coverage}', [AdminController::class, 'coverageShow'])->name('coverage.show');
        Route::post('coverage', [AdminController::class, 'coverageStore'])->name('coverage.store');
        Route::post('coverage/{coverage}', [AdminController::class, 'coverageUpdate'])->name('coverage.update');
        Route::delete('coverage/{coverage}', [AdminController::class, 'coverageDestroy'])->middleware('superadmin')->name('coverage.destroy');

        Route::get('media-servers/{mediaServer}', [AdminController::class, 'mediaServerShow'])->name('media-servers.show');
        Route::post('media-servers', [AdminController::class, 'mediaServerStore'])->name('media-servers.store');
        Route::post('media-servers/{mediaServer}', [AdminController::class, 'mediaServerUpdate'])->name('media-servers.update');
        Route::delete('media-servers/{mediaServer}', [AdminController::class, 'mediaServerDestroy'])->middleware('superadmin')->name('media-servers.destroy');

        Route::get('internet-hero-slides/{internetHeroSlide}', [AdminController::class, 'internetHeroSlideShow'])->name('internet-hero-slides.show');
        Route::post('internet-hero-slides', [AdminController::class, 'internetHeroSlideStore'])->name('internet-hero-slides.store');
        Route::post('internet-hero-slides/{internetHeroSlide}', [AdminController::class, 'internetHeroSlideUpdate'])->name('internet-hero-slides.update');
        Route::delete('internet-hero-slides/{internetHeroSlide}', [AdminController::class, 'internetHeroSlideDestroy'])->middleware('superadmin')->name('internet-hero-slides.destroy');

        Route::get('domain-hosting-plans/{domainHostingPlan}', [AdminController::class, 'domainHostingPlanShow'])->name('domain-hosting-plans.show');
        Route::post('domain-hosting-plans', [AdminController::class, 'domainHostingPlanStore'])->name('domain-hosting-plans.store');
        Route::post('domain-hosting-plans/{domainHostingPlan}', [AdminController::class, 'domainHostingPlanUpdate'])->name('domain-hosting-plans.update');
        Route::delete('domain-hosting-plans/{domainHostingPlan}', [AdminController::class, 'domainHostingPlanDestroy'])->middleware('superadmin')->name('domain-hosting-plans.destroy');

        Route::post('footer', [AdminController::class, 'footerUpdate'])->name('footer.update');
        Route::post('footer/navigation/{footerLink}', [AdminController::class, 'footerNavigationToggle'])->name('footer.navigation.toggle');
        Route::post('footer/links', [AdminController::class, 'footerLinkStore'])->name('footer.links.store');
        Route::post('footer/links/{footerLink}', [AdminController::class, 'footerLinkUpdate'])->name('footer.links.update');
        Route::delete('footer/links/{footerLink}', [AdminController::class, 'footerLinkDestroy'])->middleware('superadmin')->name('footer.links.destroy');

        Route::get('locations/{location}', [AdminController::class, 'locationShow'])->name('locations.show');
        Route::post('locations', [AdminController::class, 'locationStore'])->name('locations.store');
        Route::post('locations/{location}', [AdminController::class, 'locationUpdate'])->name('locations.update');
        Route::delete('locations/{location}', [AdminController::class, 'locationDestroy'])->middleware('superadmin')->name('locations.destroy');

        Route::get('faqs/{faq}', [AdminController::class, 'faqShow'])->name('faqs.show');
        Route::post('faqs', [AdminController::class, 'faqStore'])->name('faqs.store');
        Route::post('faqs/{faq}', [AdminController::class, 'faqUpdate'])->name('faqs.update');
        Route::delete('faqs/{faq}', [AdminController::class, 'faqDestroy'])->middleware('superadmin')->name('faqs.destroy');

        Route::get('testimonials/{testimonial}', [AdminController::class, 'testimonialShow'])->name('testimonials.show');
        Route::post('testimonials', [AdminController::class, 'testimonialStore'])->name('testimonials.store');
        Route::post('testimonials/{testimonial}', [AdminController::class, 'testimonialUpdate'])->name('testimonials.update');
        Route::delete('testimonials/{testimonial}', [AdminController::class, 'testimonialDestroy'])->middleware('superadmin')->name('testimonials.destroy');

        Route::get('marquee/{marqueeItem}', [AdminController::class, 'marqueeShow'])->name('marquee.show');
        Route::post('marquee', [AdminController::class, 'marqueeStore'])->name('marquee.store');
        Route::post('marquee/{marqueeItem}', [AdminController::class, 'marqueeUpdate'])->name('marquee.update');
        Route::delete('marquee/{marqueeItem}', [AdminController::class, 'marqueeDestroy'])->middleware('superadmin')->name('marquee.destroy');
    });
});
