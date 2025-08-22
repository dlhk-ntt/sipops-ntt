<?php

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cookie;
use App\Http\Controllers\MapController;
use Illuminate\Support\Facades\Request;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ChartController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ShpFileController;
use App\Http\Controllers\TabularController;
use App\Http\Controllers\Auth\UserController;
use App\Http\Controllers\CommodityController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\RegulationController;
use App\Http\Controllers\DetailChartController;
use App\Http\Controllers\MasterChartController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomDashboardController;
use App\Http\Controllers\Admin\ItemUnitController;
use App\Http\Controllers\Admin\KpsGroupController;
use App\Http\Controllers\Admin\HomeAdminController;
use App\Http\Controllers\Reference\KabkotaController;
use App\Http\Controllers\Reference\ProvinsiController;
use App\Http\Controllers\Reference\PSSchemeController;
use App\Http\Controllers\Admin\DetailTabularController;
use App\Http\Controllers\Admin\InboxController;
use App\Http\Controllers\Admin\MasterTabularController;
use App\Http\Controllers\Admin\ReferenceDataController;
use App\Http\Controllers\Admin\UtilityController;
use App\Http\Controllers\DataValidationController;
use App\Http\Controllers\Reference\KupsClassController;
use App\Http\Controllers\DetailThematicTabularController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\InfoboxController;
use App\Http\Controllers\KuesionerController;
use App\Http\Controllers\MasterThematicTabularController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Reference\KelembagaanController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ShpFileInteractiveController;
use App\Http\Controllers\StaticPagesController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome', [
//         'page_title' => 'Templet',
//         'menu_content' => 'Contoh konten',
//         'breadcrumb' => 'Contoh',
//     ]);
// });

/** Main Page */
// Route::get('/', [HomeController::class, 'index']);
// Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/', [HomeController::class, 'index_custom'])->middleware('logvisit');
Route::get('/home', [HomeController::class, 'index_custom'])->middleware('logvisit')->name('home');

/* Set app locale & store into cookie
 * ref: https://laracasts.com/discuss/channels/laravel/set-lang-with-cookie?reply=612813
*/
Route::get('/lang/{locale}', function ($locale) {
    if (!in_array($locale, ['id', 'en'])) {
        abort(400);
    }
    Cookie::queue(Cookie::make('lang', $locale, 1440));
    return back();
});
if (Request::hasCookie('lang')) {
    App::setLocale(explode("|",Crypt::decrypt(Cookie::get('lang'), false))[1]);
}
/* /Set app locale */

/** Login, Register, Logout */
Route::get('/login', [LoginController::class, 'index'])->middleware('guest');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::get('/logout', [LoginController::class, 'logout']);
Route::get('/register', [RegisterController::class, 'index'])->middleware('guest');
Route::post('/register', [RegisterController::class, 'store']);

/** Application Pages */
/** Map */
// Route::get('/map', [MapController::class, 'index']);
Route::get('/map', [MapController::class, 'sandbox']);
Route::get('/interactive-map', [MapController::class, 'index']);
Route::get('/land-access', [MapController::class, 'land_access']);
Route::get('/land-accesss', [MapController::class, 'sandbox_akseslahan']);
Route::get('/land-accesss2', [MapController::class, 'sandbox_akseslahan2']);
Route::get('/map-iframe', [MapController::class, 'map_iframe']);
Route::get('/iframe-landaccess', [MapController::class, 'iframe_landaccess']);
Route::get('/iframe-interactive', [MapController::class, 'iframe_interactive']);
Route::get('/kabkota/json', [KabkotaController::class, 'getjson']);
Route::get('/shpfile/load/{id}', [ShpFileController::class, 'loadshp']);
Route::get('/shpfile/load/{id}/{param}', [ShpFileController::class, 'loadshp']);
Route::get('/shpfile/load2/{id}/{param}', [ShpFileController::class, 'loadshp2']);
Route::get('/shpfile/field/{table}', [ShpFileController::class, 'getfields']);
Route::get('/shpfile/fieldvalue/{table}/{field}', [ShpFileController::class, 'getfieldvalue']);
Route::get('/shpfile-in/load/{id}', [ShpFileInteractiveController::class, 'loadshp']);
Route::get('/shpfile-in/load/{id}/{param}', [ShpFileInteractiveController::class, 'loadshp']);
Route::get('/shpfile-in/field/{table}', [ShpFileInteractiveController::class, 'getfields']);
Route::get('/shpfile-in/fieldvalue/{table}/{field}', [ShpFileInteractiveController::class, 'getfieldvalue']);
Route::get('/shpfile-in/name/{id}', [ShpFileInteractiveController::class, 'gettablename']);
Route::get('/provinsi/getlist/{term}', [ProvinsiController::class, 'getlistprovinsi']);
Route::get('/provinsi/set/{id}', [ProvinsiController::class, 'getprovinsi']);
Route::get('/kabkota/getlist/{term}/{provid?}', [KabkotaController::class, 'getlistkabkota']);
Route::get('/kabkota/set/{id}', [KabkotaController::class, 'getkabkota']);
/** Kuesioner */
Route::get('/kuesioner/{id}', [KuesionerController::class, 'show']);
/** Infobox */
Route::get('/infobox/getlist', [InfoboxController::class, 'getlistinfobox']);
Route::get('/infobox/title/{id}', [InfoboxController::class, 'getinfobox']);
Route::get('/infobox/load/{id}', [InfoboxController::class, 'geninfobox']);
/** Data */
Route::get('/tabular', [TabularController::class, 'index']);
Route::get('/tabular/{id}/detail', [TabularController::class, 'detail']);
Route::get('/tabular/listdetail/{id}', [DetailTabularController::class, 'getdetaillist']);
Route::get('/tabular/datatype/{id}', [DetailTabularController::class, 'getdatatype']);
Route::middleware('auth')->group(function() {
    Route::get('/tabular/manage', [TabularController::class, 'manage']);
    Route::get('/tabular/manage/{id}', [TabularController::class, 'managedetail']);
    Route::get('/tabular/manage/{id}/add', [TabularController::class, 'add']);
    Route::post('/tabular/manage/{id}/store', [TabularController::class, 'store']);
    Route::get('/tabular/manage/{id}/edit/{data_id}', [TabularController::class, 'edit']);
    Route::put('/tabular/manage/{id}/update/{data_id}', [TabularController::class, 'update']);
    Route::delete('/tabular/manage/{id}/delete/{data_id}', [TabularController::class, 'destroy']);
});
Route::get('/thematic/{id}/detail', [TabularController::class, 'detailthematic']);
Route::get('/chart', [ChartController::class, 'index']);
Route::get('/chart/{id}/detail', [ChartController::class, 'detail']);
Route::get('/chart/load/{id}', [ChartController::class, 'genchart']);
Route::get('/chart/getlist', [ChartController::class, 'getlistchart']);
Route::get('/chart/name/{id}', [ChartController::class, 'getchart']);
/** Article */
Route::get('/article', [ArticleController::class, 'index']);
Route::middleware('auth')->group(function() {
    Route::get('/article/manage', [ArticleController::class, 'manage']);
    Route::get('/article/manage/add', [ArticleController::class, 'add']);
    Route::post('/article/manage/store', [ArticleController::class, 'store']);
    Route::get('/article/manage/{id}', [ArticleController::class, 'edit']);
    Route::put('/article/manage/{id}', [ArticleController::class, 'update']);
    Route::post('/article/manage/upload', [ArticleController::class, 'upload'])->name('article.upload');
    Route::delete('/article/manage/{id}', [ArticleController::class, 'destroy']);
});
Route::get('/article/getlist', [ArticleController::class, 'getlistarticle']);
Route::get('/article/title/{id}', [ArticleController::class, 'getarticle']);
Route::get('/article/{article:slug}', [ArticleController::class, 'show']);
Route::get('/article/category/{category:slug}', [CategoryController::class, 'show']);
Route::get('/article/author/{user:name}', [UserController::class, 'show']);
/** Gallery */
Route::get('/gallery', [GalleryController::class, 'index']);
Route::middleware(['auth','admin'])->group(function() {
    Route::get('/gallery/manage', [GalleryController::class, 'manage']);
    Route::get('/gallery/manage/add', [GalleryController::class, 'add']);
    Route::post('/gallery/manage/store', [GalleryController::class, 'store']);
    Route::get('/gallery/manage/{id}', [GalleryController::class, 'edit']);
    Route::put('/gallery/manage/{id}', [GalleryController::class, 'update']);
    Route::post('/gallery/manage/upload', [GalleryController::class, 'upload'])->name('article.upload');
    Route::delete('/gallery/manage/{id}', [GalleryController::class, 'destroy']);
});
Route::get('/gallery/{gallery:slug}', [GalleryController::class, 'show']);
/** Commodity */
Route::get('/commodity/hhk', [CommodityController::class, 'index_hhk']);
Route::get('/commodity/hhbk', [CommodityController::class, 'index_hhbk']);
Route::get('/commodity/{id}/detail', [CommodityController::class, 'detail']);
Route::get('/commodity/load/{id}', [CommodityController::class, 'loadcommodity']);
Route::middleware('auth')->group(function() {
    Route::get('/commodity/manage', [CommodityController::class, 'manage']);
    Route::get('/commodity/manage/add', [CommodityController::class, 'add']);
    Route::post('/commodity/manage/store', [CommodityController::class, 'store']);
    Route::get('/commodity/manage/{id}', [CommodityController::class, 'edit']);
    Route::put('/commodity/manage/{id}', [CommodityController::class, 'update']);
    Route::delete('/commodity/manage/{id}', [CommodityController::class, 'destroy']);
});
/** Regulation */
Route::get('/regulation', [RegulationController::class, 'index']);
Route::get('/regulation/{id}', [RegulationController::class, 'show']);
Route::any('ViewerJS/{all?}', function() {
    return View::make('ViewerJS.index');
});
/** Static Pages */
Route::controller(StaticPagesController::class)->group(function() {
    Route::get('/about', 'about');
    Route::get('/guides', 'guides');
    Route::get('/guides/{type}', 'show_guide');
    Route::get('/contact', 'contact');
    Route::post('/contact/store', 'save_inbox');
});
/** Notification */
Route::middleware('auth')->group(function () {
    Route::get('/notification', [NotificationController::class, 'getNotificationList']);
    Route::get('/notification/cnt', [NotificationController::class, 'getCntNotification']);
    Route::get('/notification/{id}', [NotificationController::class, 'showDetail']);
    Route::post('/notification/seen', [NotificationController::class, 'setSeen']);
});
/** Searching */
Route::post('/search', [SearchController::class, 'searchResult']);

/***** Admin Pages *****/
Route::middleware(['auth','admin'])->group(function() {
    Route::get('/admin', [HomeAdminController::class, 'index']);
    /** User */
    Route::controller(UserController::class)->group(function() {
        Route::get('/admin/user', 'index');
        Route::get('/admin/user/{id}/detail', 'detail');
        Route::get('/admin/user/add', 'add');
        Route::post('/admin/user/store', 'store');
        Route::get('/admin/user/{id}', 'edit');
        Route::put('/admin/user/{id}', 'update');
        Route::get('/admin/user/pass/{id}', 'password');
        Route::put('/admin/user/pass/{id}', 'updatepassword');
        Route::delete('/admin/user/{id}', 'destroy');
    });
    Route::get('/admin/author', [ArticleController::class, 'authorlist']);
    /** Reference Data */
    Route::get('/admin/referencedata', [ReferenceDataController::class, 'index']);
    /** PS Scheme */
    Route::get('/admin/psscheme', [PSSchemeController::class, 'index']);
    /** Provinsi */
    Route::get('/admin/provinsi', [ProvinsiController::class, 'index']);
    /** Kabkota */
    Route::get('/admin/kabkota', [KabkotaController::class, 'index']);
    /** Kelembagaan */
    Route::get('/admin/kelembagaan', [KelembagaanController::class, 'index']);
    /** KUPS Class */
    Route::get('/admin/kupsclass', [KupsClassController::class, 'index']);
    /** Category */
    Route::controller(CategoryController::class)->group(function() {
        Route::get('/admin/category', 'index');
        Route::get('/admin/category/add', 'add');
        Route::post('/admin/category/store', 'store');
        Route::get('/admin/category/{id}', 'edit');
        Route::put('/admin/category/{id}', 'update');
        Route::delete('/admin/category/{id}', 'destroy');
    });
    /** KPS Group */
    Route::controller(KpsGroupController::class)->group(function() {
        Route::get('/admin/kpsgroup', 'index');
        Route::get('/admin/kpsgroup/add', 'add');
        Route::post('/admin/kpsgroup/store', 'store');
        Route::get('/admin/kpsgroup/{id}', 'edit');
        Route::put('/admin/kpsgroup/{id}', 'update');
        Route::delete('/admin/kpsgroup/{id}', 'destroy');
    });
    /** Item Unit */
    Route::controller(ItemUnitController::class)->group(function() {
        Route::get('/admin/unit', 'index');
        Route::get('/admin/unit/add', 'add');
        Route::post('/admin/unit/store', 'store');
        Route::get('/admin/unit/{id}', 'edit');
        Route::put('/admin/unit/{id}', 'update');
        Route::delete('/admin/unit/{id}', 'destroy');
    });
    /** Tabular Structure */
    Route::controller(MasterTabularController::class)->group(function() {
        Route::get('/admin/tabular', 'index');
        Route::get('/admin/tabular/add', 'add');
        Route::post('/admin/tabular/store', 'store');
        Route::get('/admin/tabular/{id}', 'edit');
        Route::put('/admin/tabular/{id}', 'update');
        Route::post('/admin/tabular/{id}/gentable', 'generatetable');
        Route::post('/admin/tabular/{id}/deltable', 'deletetable');
        Route::get('/admin/tabular/{id}/migrate', 'migrate');
        Route::get('/admin/tabular/{id}/gettemplate', 'gettemplate');
        Route::post('/admin/tabular/{id}/domigrate', 'domigrate');
        Route::delete('/admin/tabular/{id}', 'destroy');
    });
    Route::controller(DetailTabularController::class)->group(function() {
        Route::get('/admin/dtabular/{m_id}', 'index');
        Route::get('/admin/dtabular/{m_id}/order', 'reorder');
        Route::put('/admin/dtabular/{m_id}/saveorder', 'saveorder');
        Route::get('/admin/dtabular/{m_id}/add', 'add');
        Route::post('/admin/dtabular/{m_id}/store', 'store');
        Route::get('/admin/dtabular/{m_id}/{d_id}', 'edit');
        Route::put('/admin/dtabular/{m_id}/{d_id}', 'update');
        Route::delete('/admin/dtabular/{m_id}/{d_id}', 'destroy');
    });
    Route::controller(MasterThematicTabularController::class)->group(function() {
        Route::get('/admin/thematic/add', 'add');
        Route::post('/admin/thematic/store', 'store');
        Route::get('/admin/thematic/{id}', 'edit');
        Route::put('/admin/thematic/{id}', 'update');
        Route::delete('/admin/thematic/{id}', 'destroy');
    });
    Route::controller(DetailThematicTabularController::class)->group(function() {
        Route::get('/admin/dthematic/{m_id}', 'index');
        Route::get('/admin/dthematic/{m_id}/add', 'add');
        Route::post('/admin/dthematic/{m_id}/store', 'store');
        Route::get('/admin/dthematic/{m_id}/{d_id}', 'edit');
        Route::put('/admin/dthematic/{m_id}/{d_id}', 'update');
        Route::delete('/admin/dthematic/{m_id}/{d_id}', 'destroy');
    });
    /** Chart Structure */
    Route::controller(MasterChartController::class)->group(function() {
        Route::get('/admin/chart', 'index');
        Route::get('/admin/chart/add', 'add');
        Route::post('/admin/chart/store', 'store');
        Route::get('/admin/chart/{id}', 'edit');
        Route::put('/admin/chart/{id}', 'update');
        Route::delete('/admin/chart/{id}', 'destroy');
    });
    Route::controller(DetailChartController::class)->group(function() {
        Route::get('/admin/dchart/{m_id}', 'index');
        Route::get('/admin/dchart/{m_id}/add', 'add');
        Route::post('/admin/dchart/{m_id}/store', 'store');
        Route::get('/admin/dchart/{m_id}/{d_id}', 'edit');
        Route::put('/admin/dchart/{m_id}/{d_id}', 'update');
        Route::delete('/admin/dchart/{m_id}/{d_id}', 'destroy');
    });
    /** SHP File */
    /** SHP File management for land access is "disabled", since the functionality is moved into land access app */
    // Route::controller(ShpFileController::class)->group(function() {
    //     Route::get('/admin/shpfile', 'index');
    //     Route::get('/admin/shpfile/{id}/detail', 'detail');
    //     Route::get('/admin/shpfile/{id}/preview', 'preview');
    //     Route::get('/admin/shpfile/add', 'add');
    //     Route::post('/admin/shpfile/store', 'store');
    //     Route::post('/admin/shpfile/storezip', 'storezip');
    //     Route::get('/admin/shpfile/merge', 'merge');
    //     Route::post('/admin/shpfile/domerge', 'domerge');
    //     Route::get('/admin/shpfile/{id}', 'edit');
    //     Route::put('/admin/shpfile/{id}', 'update');
    //     Route::delete('/admin/shpfile/{id}', 'destroy');
    // });
    Route::controller(ShpFileInteractiveController::class)->group(function() {
        Route::get('/admin/shpfile-in', 'index');
        Route::get('/admin/shpfile-in/{id}/detail', 'detail');
        Route::get('/admin/shpfile-in/{id}/preview', 'preview');
        Route::get('/admin/shpfile-in/add', 'add');
        Route::post('/admin/shpfile-in/store', 'store');
        Route::post('/admin/shpfile-in/storezip', 'storezip');
        Route::get('/admin/shpfile-in/merge', 'merge');
        Route::get('/admin/shpfile-in/{id}', 'edit');
        Route::put('/admin/shpfile-in/{id}', 'update');
        Route::delete('/admin/shpfile-in/{id}', 'destroy');
    });
    /** Regulation */
    Route::controller(RegulationController::class)->group(function() {
        Route::get('/admin/regulation', 'manage');
        Route::get('/admin/regulation/add', 'add');
        Route::post('/admin/regulation/store', 'store');
        Route::get('/admin/regulation/{id}', 'edit');
        Route::put('/admin/regulation/{id}', 'update');
        Route::delete('/admin/regulation/{id}', 'destroy');
    });
    /** App Info & Land Access Integration */
    Route::controller(StaticPagesController::class)->group(function() {
        Route::get('/admin/appinfo', 'appinfo');
        Route::put('/admin/appinfo', 'update');
        Route::get('/admin/landaccess', 'landaccess');
        Route::put('/admin/landaccess', 'update_landaccess');
    });
    /** Custom Dashboard */
    Route::controller(HomeController::class)->group(function() {
        Route::get('/admin/dashboard', 'customdashboard');
        Route::put('/admin/dashboard', 'updatecustomdashboard');
    });
    Route::get('/admin/utility/import/{what}', [UtilityController::class, 'import_data_ntt']);
    /** Data Validation */
    Route::controller(DataValidationController::class)->group(function() {
        Route::get('/admin/validation', 'index');
        Route::get('/admin/validation/{id}', 'detail');
        Route::put('/admin/validation/{id}', 'update');
    });
    /** Visitor Inbox */
    Route::controller(InboxController::class)->group(function() {
        Route::get('/admin/inbox', 'index');
        Route::get('/admin/inbox/{id}', 'detail');
    });
    /** Info Box */
    Route::controller(InfoboxController::class)->group(function() {
        Route::get('/admin/infobox', 'index');
        Route::get('/admin/infobox/add', 'add');
        Route::post('/admin/infobox/store', 'store');
        Route::get('/admin/infobox/{id}', 'edit');
        Route::put('/admin/infobox/{id}', 'update');
        Route::delete('/admin/infobox/{id}', 'destroy');
    });
});
