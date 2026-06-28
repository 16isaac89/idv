<?php

Route::redirect('/', '/login');
Route::get('/home', function () {
    if (session('status')) {
        return redirect()->route('admin.home')->with('status', session('status'));
    }
    return redirect()->route('admin.home');
});

Auth::routes(['register' => false]);

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'namespace' => 'App\\Http\\Controllers\\Admin', 'middleware' => ['auth']], function () {
    Route::get('/', 'HomeController@index')->name('home');
    Route::get('/dashboard', 'HomeController@index')->name('dashboard');

    // Hierarchy
    Route::resource('regions', 'RegionController');
    Route::delete('regions/destroy', 'RegionController@massDestroy')->name('regions.massDestroy');
    Route::resource('districts', 'DistrictController');
    Route::delete('districts/destroy', 'DistrictController@massDestroy')->name('districts.massDestroy');
    Route::resource('counties', 'CountyController');
    Route::delete('counties/destroy', 'CountyController@massDestroy')->name('counties.massDestroy');
    Route::resource('sub-counties', 'SubCountyController');
    Route::delete('sub-counties/destroy', 'SubCountyController@massDestroy')->name('sub-counties.massDestroy');
    Route::resource('parishes', 'ParishController');
    Route::delete('parishes/destroy', 'ParishController@massDestroy')->name('parishes.massDestroy');
    Route::resource('villages', 'VillageController');
    Route::delete('villages/destroy', 'VillageController@massDestroy')->name('villages.massDestroy');

    // Households
    Route::resource('households', 'HouseholdController');
    Route::delete('households/destroy', 'HouseholdController@massDestroy')->name('households.massDestroy');
    Route::resource('individuals', 'IndividualController');
    Route::delete('individuals/destroy', 'IndividualController@massDestroy')->name('individuals.massDestroy');

    // Permissions (existing)
    Route::delete('permissions/destroy', 'PermissionsController@massDestroy')->name('permissions.massDestroy');
    Route::resource('permissions', 'PermissionsController');

    // Roles (existing)
    Route::delete('roles/destroy', 'RolesController@massDestroy')->name('roles.massDestroy');
    Route::resource('roles', 'RolesController');

    // Users (existing)
    Route::delete('users/destroy', 'UsersController@massDestroy')->name('users.massDestroy');
    Route::post('users/media', 'UsersController@storeMedia')->name('users.storeMedia');
    Route::post('users/ckmedia', 'UsersController@storeCKEditorImages')->name('users.storeCKEditorImages');
    Route::post('users/parse-csv-import', 'UsersController@parseCsvImport')->name('users.parseCsvImport');
    Route::post('users/process-csv-import', 'UsersController@processCsvImport')->name('users.processCsvImport');
    Route::resource('users', 'UsersController');

    // Audit Logs (existing)
    Route::resource('audit-logs', 'AuditLogsController', ['except' => ['create', 'store', 'edit', 'update', 'destroy']]);

    // Reports
    Route::get('reports', 'ReportController@index')->name('reports.index');
    Route::get('reports/downloads', 'ReportController@downloads')->name('reports.downloads');
    Route::get('reports/downloads/{exportJob}', 'ReportController@download')->name('reports.file');
    Route::get('reports/{type}', 'ReportController@show')->name('reports.show');
    Route::get('reports/{type}/export', 'ReportController@export')->name('reports.export');
    Route::get('reports/{type}/print', 'ReportController@print')->name('reports.print');

    // Member (existing)
    Route::delete('members/destroy', 'MemberController@massDestroy')->name('members.massDestroy');
    Route::post('members/parse-csv-import', 'MemberController@parseCsvImport')->name('members.parseCsvImport');
    Route::post('members/process-csv-import', 'MemberController@processCsvImport')->name('members.processCsvImport');
    Route::resource('members', 'MemberController');

    Route::get('global-search', 'GlobalSearchController@search')->name('globalSearch');
});

Route::group(['prefix' => 'profile', 'as' => 'profile.', 'namespace' => 'App\\Http\\Controllers\\Auth', 'middleware' => ['auth']], function () {
    if (file_exists(app_path('Http/Controllers/Auth/ChangePasswordController.php'))) {
        Route::get('password', 'ChangePasswordController@edit')->name('password.edit');
        Route::post('password', 'ChangePasswordController@update')->name('password.update');
        Route::post('profile', 'ChangePasswordController@updateProfile')->name('password.updateProfile');
        Route::post('profile/destroy', 'ChangePasswordController@destroy')->name('password.destroyProfile');
    }
});
