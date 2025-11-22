<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{UserController, RoleController,
    SidebarController,MenuController,
    ModuleController,ModuleTypeController,
    MenuLandingPageController,
    ModulePositionController,FrontendController,
    AgendaController,
    DataPendudukController,
    ImportController,
    InformasiPublikController,APBdesaController};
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

Route::get('/', [FrontendController::class, 'showMenuPage'])
    ->defaults('menu_slug', 'beranda')
    ->name('beranda');





Auth::routes();
//sidebar
use Illuminate\Support\Str;

Route::get('/sidebar-partial', function () {
    $current = request()->query('current', request()->path());
    return view('layouts.partials.sidebar', compact('current'));
})->name('sidebar.partial');



Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/users', [App\Http\Controllers\UserController::class, 'index'])->name('users.index');
Route::get('users/get', [UserController::class, 'getUsers'])->name('users.get');
Route::post('/users/update/{id}', [UserController::class, 'updateUser'])->name('users.update');
Route::post('/users/store', [UserController::class, 'store'])->name('users.store');
Route::delete('/users/delete/{id}', [UserController::class, 'destroy'])->name('users.delete');
Route::get('/users/roles/', [UserController::class, 'getRoles'])->name('users.roles');
//role & permission

Route::get('/role', [App\Http\Controllers\RoleController::class, 'index'])->name('role.index');
Route::get('/role-permission', [RoleController::class, 'getRolesPermissions'])->name('role-permission.get');
Route::post('role-permission/store', [RoleController::class, 'store']);
Route::put('/permissions/update/{id}', [RoleController::class, 'updatePermission'])->name('permissions.update');
Route::put('/role/update/{id}', [RoleController::class, 'update'])->name('role.update');
Route::post('/permissions', [RoleController::class, 'permissionStore'])->name('permission.store');
Route::put('/role', [RoleController::class, 'roleStore'])->name('role.store');
Route::delete('/role-roles/delete/{id}', [RoleController::class, 'destroy'])->name('role.delete');
Route::post('/role-roles/store', [RoleController::class, 'roleStore'])->name('role.roleStore');
Route::delete('/role-permissions/delete/{id}', [RoleController::class, 'rolePermissionDestroy']);

// user-role
Route::get('/user-role', [App\Http\Controllers\UserRoleController::class, 'index'])->name('userRole.index');
Route::get('/user-role-getUsers', [App\Http\Controllers\UserRoleController::class, 'getUsers'])->name('userRole.users');
Route::get('/user-role-by-user/{id}', [App\Http\Controllers\UserRoleController::class, 'getUserRoles']);
Route::post('/user-role-update', [App\Http\Controllers\UserRoleController::class, 'update']);

// user-role
Route::get('/user-permission', [App\Http\Controllers\UserPermissionController::class, 'index'])->name('userPermission.index');
Route::get('/user-permission-getUsers', [App\Http\Controllers\UserPermissionController::class, 'getUsers'])->name('userPermission.users');
Route::get('/user-permission-by-user/{id}', [App\Http\Controllers\UserPermissionController::class, 'getUserPermissions']);
Route::post('/user-permission-update', [App\Http\Controllers\UserPermissionController::class, 'update']);

// web.php
Route::middleware(['auth'])->get('/sidebar-menu', [SidebarController::class, 'getMenu']);

Route::get('/menu', [App\Http\Controllers\MenuController::class, 'index'])->name('menu.index');
Route::post('/menu/store', [App\Http\Controllers\MenuController::class, 'store'])->name('menu.store');
Route::get('/get-menus-tree', [MenuController::class, 'getMenusForDatatable']);
Route::get('/get-parent-menus', [App\Http\Controllers\MenuController::class, 'getParentMenus'])->name('menu.getparentmenus');
Route::get('/get-role-menus', [App\Http\Controllers\MenuController::class, 'getRoleMenus'])->name('menu.getrolemenus');
Route::get('/get-permission-menus', [App\Http\Controllers\MenuController::class, 'getPermissionMenus'])->name('menu.getpermissionmenus');

Route::get('/menu/{id}/edit', [App\Http\Controllers\MenuController::class, 'edit']);
Route::post('/update-menu-order', [MenuController::class, 'updateOrder']);
Route::get('/menu-sidebar', [MenuController::class, 'getSidebarHtml']);

Route::get('/module', [ModuleController::class, 'index'])->name('module.index');
Route::get('/module/data', [ModuleController::class, 'getModules'])->name('module.data');
Route::post('/module/store', [ModuleController::class, 'store'])->name('modules.store');
Route::delete('/module/delete/{id}', [ModuleController::class, 'destroy'])->name('modules.delete');
Route::post('/upload-image', [ModuleController::class, 'uploadImage']);

Route::get('/moduletype', [ModuleTypeController::class, 'index'])->name('moduletype.index');
Route::get('/moduletype/data', [ModuleTypeController::class, 'getModuleType'])->name('moduletype.data');
Route::post('/moduletype/store', [ModuleTypeController::class, 'store'])->name('moduletype.store');

Route::get('/module_position', [ModulePositionController::class, 'index'])->name('module_position.index');
Route::get('/module_position/data', [ModulePositionController::class, 'getModulePosition'])->name('module_position.data');
Route::post('/module_position/store', [ModulePositionController::class, 'store'])->name('module_positions.store');
Route::post('/module_positions/update/{id}', [ModulePositionController::class, 'update'])->name('module_positions.update');
Route::delete('/module_positions/delete/{id}', [ModulePositionController::class, 'destroy'])->name('module_position.delete');


Route::get('/apbdes_categories', [APBdesaController::class, 'category'])->name('apbdes_categories.index');
Route::post('/apbdes_categories/store', [APBdesaController::class, 'categoryStore'])->name('apbdes_categories.store');
Route::get('/get-data-categories', [APBdesaController::class, 'getApbdesCategory'])->name('getApbdesCategory');
Route::delete('/apbdes_categories/delete/{id}', [APBdesaController::class, 'categoryDestroy'])->name('categories.destroy');


Route::get('/apbdes-items', [APBdesaController::class, 'items'])->name('apbdesa.index');
Route::get('/get-data-items', [APBdesaController::class, 'getApbdesItems'])->name('getApbdesItems');
Route::post('/apbdes-items/store', [APBdesaController::class, 'itemsStore'])->name('apbdes_items.store');

Route::post('/periods/store', [APBdesaController::class, 'periodStore'])->name('periods.store');


Route::get('/income-summary', [APBdesaController::class, 'incomeSummaries'])->name('income_summaries.index');
Route::get('/get-details/{period_id}', [APBdesaController::class, 'getDetails'])->name('get.details');


Route::get('/data-penduduk', [DataPendudukController::class, 'index'])->name('penduduk.index');
Route::get('/get-data-penduduk', [DataPendudukController::class, 'getDataPenduduk'])->name('getDataPenduduk');
Route::post('/penduduk/store', [DataPendudukController::class, 'store'])->name('penduduk.store');
Route::post('/penduduk/import', [ImportController::class, 'import'])->name('penduduk.import');
Route::get('/download/template-excel', [DataPendudukController::class, 'template'])->name('template.download');


Route::get('/data-informasi-publik', [InformasiPublikController::class, 'index'])->name('informasi.index');
Route::get('/get-data-informasi-publik', [InformasiPublikController::class, 'getDataInformasiPublik'])->name('getInformasi');
Route::post('/informasi-publik/store', [InformasiPublikController::class, 'store'])->name('informasi.store');


Route::get('/menus', [ModulePositionController::class, 'getMenus']);
Route::get('/menu_landing_page', [MenuLandingPageController::class, 'index'])->name('menu_landing_page.index');
Route::get('/menu_landing_page/data', [MenuLandingPageController::class, 'getMenus'])->name('menu_landing_page.data');
Route::get('/parent-menus', [MenuLandingPageController::class, 'getParentMenus'])->name('menu_landing_page.store');
Route::post('/menu_landing_page/store', [MenuLandingPageController::class, 'store'])->name('menu_landing_page.store');
Route::delete('/menu_landing_page/delete/{id}', [MenuLandingPageController::class, 'destroy'])->name('menu_landing_page.delete');


Route::get('/admin/agenda', [AgendaController::class, 'index'])->name('agenda.index');


Route::get('/{slug}/{berita_slug?}', [FrontendController::class, 'showMenuPage']);
Route::get('/berita/{berita_slug?}', [FrontendController::class, 'showBerita']);

