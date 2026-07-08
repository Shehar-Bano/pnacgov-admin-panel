<?php

use App\Http\Controllers\admin\AgendaController;
use App\Http\Controllers\admin\ApplicationController;
use App\Http\Controllers\admin\ApplicationFormController;
use App\Http\Controllers\admin\AssessmentController;
use App\Http\Controllers\admin\AssessmentTypeController;
use App\Http\Controllers\admin\AssessorController;
use App\Http\Controllers\admin\CABCycleController;
use App\Http\Controllers\admin\Category22000Controller;
use App\Http\Controllers\admin\CertificationIAFCodeController;
use App\Http\Controllers\admin\CertificationIAFMD9Controller;
use App\Http\Controllers\admin\ClientSatisficationController;
use App\Http\Controllers\admin\Cluster22000Controller;
use App\Http\Controllers\admin\DashboardContoller;
use App\Http\Controllers\admin\DocumentController;
use App\Http\Controllers\admin\FillFormClausesController;
use App\Http\Controllers\admin\FindingController;
use App\Http\Controllers\admin\IAFMD1622000Controller;
use App\Http\Controllers\admin\InvoiceController;
use App\Http\Controllers\admin\MainTechnical13485Controller;
use App\Http\Controllers\admin\NCGradingController;
use App\Http\Controllers\admin\PermissionController;
use App\Http\Controllers\admin\ReferralClauseController;
use App\Http\Controllers\admin\RoleController;
use App\Http\Controllers\admin\SchemeController;
use App\Http\Controllers\admin\StandardClauseController;
use App\Http\Controllers\admin\StandardClausesController;
use App\Http\Controllers\admin\SubCategory22000Controller;
use App\Http\Controllers\admin\SubFieldController;
use App\Http\Controllers\admin\SubSchemeController;
use App\Http\Controllers\admin\TechnicalAreaController;
use App\Http\Controllers\admin\TechnicalClusterController;
use App\Http\Controllers\admin\TestingFieldController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

// /*
// |--------------------------------------------------------------------------
// | Web Routes
// |--------------------------------------------------------------------------
// |
// | Here is where you can register web routes for your application. These
// | routes are loaded by the RouteServiceProvider and all of them will
// | be assigned to the "web" middleware group. Make something great!
// |

Route::get('/optimize', function () {
    Artisan::call('optimize');

    return 'optimized link created successfullyyyy!';
});

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     $cab = \App\Models\CertificationGeneral::withWhereHas('declaration', function ($query) {
//                 $query->where('status', 'submited');
//             })->get();

//     $assessor = \App\Models\AssessmentPlan::all();
//             // dd($cab);

//     return view('dashboard', compact('cab', 'assessor'));

// })->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/unauthorized', function () {
    return view('errors.unauthorized');
})->name('unauthorized');

Route::middleware('auth')->group(function () {
    Route::post('change/level/{id}', [AssessorController::class, 'changeStatusLevel']);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/change-password', [PasswordController::class, 'changePassword'])->name('change.password');

    // Dashboard
    Route::get('/dashboard', [DashboardContoller::class, 'index'])->name('dashboard');

    // Admin User
    Route::get('/admin-user/index', [UserController::class, 'adminUserIndex'])->name('admin.user.index');
    Route::get('/admin-user/create', [UserController::class, 'adminUserCreate'])->name('admin.user.create');
    Route::post('/admin-user/store', [UserController::class, 'adminUserStore'])->name('admin.user.store');
    Route::get('/admin-user/show/{id}', [UserController::class, 'adminUserShow'])->name('admin.user.show');
    Route::get('/admin-user/edit/{id}', [UserController::class, 'adminUserEdit'])->name('admin.user.edit');
    Route::post('/admin-user/update/{id}', [UserController::class, 'adminUserUpdate'])->name('admin.user.update');
    Route::get('/admin-user/destroy/{id}', [UserController::class, 'adminUserDestroy'])->name('admin.user.destroy');

    // Admin User
    Route::get('/user/index', [UserController::class, 'userIndex'])->name('user.index');
    Route::get('/user/show/{id}', [UserController::class, 'userShow'])->name('user.show');

    // application
    Route::controller(ApplicationController::class)->prefix('applications')->as('application.')->group(function () {
        Route::get('index', 'applicationIndex')->name('index');
        Route::get('create', 'applicationCreate')->name('create');
        Route::post('store', 'applicationStore')->name('store');
        Route::get('edit/{id}/{category}', 'applicationEdit')->name('edit');
        Route::get('show/{id}/{category?}', 'applicationShow')->name('show');
        Route::post('update/{id}', 'applicationUpdate')->name('update');
        Route::delete('destroy/{id}/{category}', 'applicationDestroy')->name('destroy');

        Route::get('transfer-file/{id}', 'transferFile')->name('transfer.file');
        Route::post('transfer-file-to/{id}', 'transferFileTo')->name('transfer.file.to');
        Route::post('message-to-cab/{id}', 'messageToCab')->name('message.cab');
        Route::get('cab-track-record', 'cabTrackRecord')->name('track.record');
        Route::get('in-process-cabs', 'inprocessCabs')->name('inprocess.cabs');
        Route::post('approved-status/{id}', 'applicationApprovedStatus')->name('approved.status');
        Route::get('/get-departments-by-role/{roleName}', 'getDepartmentsByRole');

        Route::get('view/hcb/{id}', 'viewSubmitedHcbApplication')->name('view.hcb');
        Route::get('view/ib/{id}', 'viewSubmitedIbApplication')->name('view.ib');
        Route::get('view/mlab/{id}', 'viewSubmitedMlabApplication')->name('view.mlab');
        Route::get('view/cb-bodies/{id}', 'viewSubmitedCbBodiesApplication')->name('view.cb-bodies');

        Route::get('submited', 'submitedApplication')->name('submited.index');
        Route::get('submited/view/{id}/{category?}', 'viewSubmitedApplication')->name('submited.view');
        Route::get('submited/view-hcb/{id}', 'viewSubmitedHcbApplication')->name('submited.view-hcb');
        Route::get('submited/view-ib/{id}', 'viewSubmitedIbApplication')->name('submited.view-ib');
        Route::get('submited/view-mlab/{id}', 'viewSubmitedMlabApplication')->name('submited.view-mlab');
        Route::get('submited/view-cb-bodies/{id}', 'viewSubmitedCbBodiesApplication')->name('submited.view-cb-bodies');

        // Spelling fallbacks (double-t)
        Route::get('submitted', 'submitedApplication')->name('submitted.index');
        Route::get('submitted/view/{id}/{category?}', 'viewSubmitedApplication')->name('submitted.view');
        Route::get('submitted/view-hcb/{id}', 'viewSubmitedHcbApplication')->name('submitted.view-hcb');
        Route::get('submitted/view-ib/{id}', 'viewSubmitedIbApplication')->name('submitted.view-ib');
        Route::get('submitted/view-mlab/{id}', 'viewSubmitedMlabApplication')->name('submitted.view-mlab');
        Route::get('submitted/view-cb-bodies/{id}', 'viewSubmitedCbBodiesApplication')->name('submitted.view-cb-bodies');
    });

    Route::get('category-filter/{category}', [ApplicationController::class, 'categoryFilter'])->name('category.filter');

    // Permission
    Route::get('/permission-assign/index', [PermissionController::class, 'permissionAssignIndex'])->name('permission.assign.index');
    Route::get('/permissions/assign', [PermissionController::class, 'permissionAssign'])->name('permission.assign');
    Route::post('/permissions-assign/update', [PermissionController::class, 'permissionAssignUpdate'])->name('permission.assign.update');
    Route::get('/permissions/user/{id}', [PermissionController::class, 'getUserPermissions']);
    Route::get('/get-user-permissions/{id}', [PermissionController::class, 'getPermissions']);

    Route::get('/permission/index', [PermissionController::class, 'permissionIndex'])->name('permission.index');
    Route::post('/permissions/create', [PermissionController::class, 'permissionCreate'])->name('permission.create');
    Route::post('/permission/{id}/update', [PermissionController::class, 'permissionUpdate'])->name('permission.update');
    Route::delete('/permission/destroy/{id}', [PermissionController::class, 'permissionDestroy'])->name('permission.destroy');

    Route::delete('/permission/{id}', [PermissionController::class, 'destroy'])->name('permission.assign.destroy');

    // Role
    Route::resource('role', RoleController::class);

    // Scheme
    Route::resource('scheme', SchemeController::class);

    // Document
    Route::resource('document', DocumentController::class);

    // Client Satisfication
    Route::get('/client-satisfication/{id}', [ClientSatisficationController::class, 'clientSatisficationIndex'])->name('client-satisfication.index');
    Route::get('/client-satisfication/detail/{id}', [ClientSatisficationController::class, 'clientSatisficationdetail'])->name('client-satisfication.detail');

    // CAB Cycle
    Route::resource('cab-cycle', CABCycleController::class);
    Route::resource('assessment-type', AssessmentTypeController::class);
    Route::resource('application-forms', ApplicationFormController::class);

    Route::controller(AssessmentController::class)->prefix('assessment')->as('assessment.')->group(function () {
        // Route::get('index', 'indexAssessmentPlan')->name('index_specific');
        Route::get('index/{id}', 'index_specific')->name('index');
        Route::get('create/{category}', 'createAssessmentPlan')->name('create');
        Route::post('store', 'storeAssessmentPlan')->name('store');
        Route::post('assessor-user/store', 'storeAssessorUser')->name('user.store');
        Route::get('edit/{id}', 'editAssessmentPlan')->name('edit');
        Route::get('show/{id}', 'assessmentMark')->name('show.mark');
        Route::post('update/{id}', 'updateAssessmentPlan')->name('update');
        Route::delete('destroy/{id}', 'destroyAssessmentPlan')->name('destroy');
        Route::post('transfer-file-to/{id}', 'transferFileTo')->name('transfer.file.to');
        Route::get('pending', 'assessmentPending')->name('pending');
        Route::post('status/{id}', 'assessmentStatus')->name('status');

        Route::get('generate', 'assessmentGenerate')->name('generate');
        Route::get('generate/create/{id}', 'assessmentGenerateCreate')->name('generate.create');

    });

    // Assessor
    Route::controller(AssessorController::class)->prefix('all-assessor')->as('all-assessor.')->group(function () {
        Route::get('index', 'assessorIndex')->name('index');
        Route::get('detail/{id}', 'assessorDetail')->name('detail');
        Route::get('accreditation/show/{id}/{user_id}', 'accreditationShow')->name('accreditation.show');
        Route::post('change/status/{id}', 'changeStatus')->name('change.status');

    });

    Route::controller(FillFormClausesController::class)->prefix('fillform-clauses')->as('fillform-clauses.')->group(function () {
        Route::get('index', 'indexfillFormClauses')->name('index');
        Route::get('create', 'createfillFormClauses')->name('create');
    });
    Route::controller(StandardClausesController::class)->prefix('standard-clauses')->as('standard-clauses.')->group(function () {
        Route::get('index', 'indexStandardClauses')->name('index');
        Route::get('create', 'createStandardClauses')->name('create');
    });

    Route::controller(SubFieldController::class)->prefix('sub-field')->as('sub-field.')->group(function () {
        Route::get('index', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('store', 'store')->name('store');
        Route::get('edit/{id}', 'edit')->name('edit');
        Route::post('update/{id}', 'update')->name('update');
        Route::delete('destroy/{id}', 'destroy')->name('destroy');
    });

    Route::controller(TestingFieldController::class)->prefix('testing-field')->as('testing-field.')->group(function () {
        Route::get('index', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('store', 'store')->name('store');
        Route::get('edit/{id}', 'edit')->name('edit');
        Route::post('update/{id}', 'update')->name('update');
        Route::delete('destroy/{id}', 'destroy')->name('destroy');
        Route::get('/get-subfields/{scheme}', 'getByScheme');
        Route::get('/filter/{scheme}', 'searchFiltering')->name('filter');

    });

    Route::controller(AgendaController::class)->prefix('agenda')->as('agenda.')->group(function () {
        Route::get('index', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('store', 'store')->name('store');
        Route::get('show/{id}', 'show')->name('show');
        Route::get('edit/{id}', 'edit')->name('edit');
        Route::post('update/{id}', 'update')->name('update');
        Route::delete('destroy/{id}', 'destroy')->name('destroy');

    });
    Route::controller(CertificationIAFCodeController::class)->prefix('iaf-code')->as('iaf-code.')->group(function () {
        Route::get('index', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('store', 'store')->name('store');
        Route::get('show/{id}', 'show')->name('show');
        Route::get('edit/{id}', 'edit')->name('edit');
        Route::post('update/{id}', 'update')->name('update');
        Route::delete('destroy/{id}', 'destroy')->name('destroy');

        Route::get('/get/{code}', 'getIafCodeById')->name('fetch');

    });
    Route::controller(TechnicalClusterController::class)->prefix('technical-cluster')->as('technical-cluster.')->group(function () {
        Route::get('index', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('store', 'store')->name('store');
        Route::get('show/{id}', 'show')->name('show');
        Route::get('edit/{id}', 'edit')->name('edit');
        Route::post('update/{id}', 'update')->name('update');
        Route::delete('destroy/{id}', 'destroy')->name('destroy');

    });

    Route::resource('sub-scheme', SubSchemeController::class);

    Route::controller(MainTechnical13485Controller::class)->prefix('main-technical13485')->as('main-technical13485.')->group(function () {
        Route::get('index', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('store', 'store')->name('store');
        Route::get('show/{id}', 'show')->name('show');
        Route::get('edit/{id}', 'edit')->name('edit');
        Route::post('update/{id}', 'update')->name('update');
        Route::delete('destroy/{id}', 'destroy')->name('destroy');

    });

    Route::resource('technical-area', TechnicalAreaController::class);

    Route::controller(CertificationIAFMD9Controller::class)->prefix('iaf-md9')->as('iaf-md9.')->group(function () {
        Route::get('index', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('store', 'store')->name('store');
        Route::get('show/{id}', 'show')->name('show');
        Route::get('edit/{id}', 'edit')->name('edit');
        Route::post('update/{id}', 'update')->name('update');
        Route::delete('destroy/{id}', 'destroy')->name('destroy');
        Route::get('/get-technical-areas/{id}', 'getTechnicalAreas');
    });

    Route::controller(InvoiceController::class)->prefix('invoice')->as('invoice.')->group(function () {
        Route::get('index', 'index')->name('index');
        // Route::get('create', 'create')->name('create');
        Route::post('store', 'store')->name('store');
        // Route::get('show/{id}', 'show')->name('show');
        // Route::get('edit/{id}', 'edit')->name('edit');
        // Route::post('update/{id}', 'update')->name('update');
        // Route::delete('destroy/{id}', 'destroy')->name('destroy');
        Route::get('invoice/{id}/download', 'downloadInvoice')->name('download');

    });

    Route::get('/standard-clauses', [StandardClauseController::class, 'standardClausesIndex'])->name('dashboard.standardClauses');
    Route::post('/standard-clauses/store', [StandardClauseController::class, 'standardClausesStore'])->name('standard-clauses.store');
    Route::patch('/standard-clauses/update/{id}', [StandardClauseController::class, 'standardClausesUpdate'])->name('standard-clause.update');
    Route::delete('/standard-clauses/delete/{id}', [StandardClauseController::class, 'standardClausesDestroy'])->name('standard-clause.delete');

    Route::get('/nc-grading/index', [NCGradingController::class, 'ncGradingIndex'])->name('dashboard.ncGrading');
    Route::post('/nc-grading/store', [NCGradingController::class, 'ncGradingStore'])->name('nc-grading.store');
    Route::patch('/nc-grading/update/{id}', [NCGradingController::class, 'ncGradingUpdate'])->name('nc-grading.update');
    Route::delete('/nc-grading/delete/{id}', [NCGradingController::class, 'ncGradingDestroy'])->name('nc-grading.delete');

    Route::get('/Referral-Clauses', [ReferralClauseController::class, 'standardClausesIndex'])->name('dashboard.referralClause');
    Route::post('/Referral-Clauses/store', [ReferralClauseController::class, 'standardClausesStore'])->name('referralClause.store');
    Route::patch('/Referral-Clauses/update/{id}', [ReferralClauseController::class, 'standardClausesUpdate'])->name('referralClause.update');
    Route::delete('/Referral-Clauses/delete/{id}', [ReferralClauseController::class, 'standardClausesDestroy'])->name('referralClause.delete');

    Route::get('/Finding', [FindingController::class, 'standardClausesIndex'])->name('dashboard.finding');
    Route::post('/Finding/store', [FindingController::class, 'standardClausesStore'])->name('finding.store');
    Route::patch('/Finding/update/{id}', [FindingController::class, 'standardClausesUpdate'])->name('finding.update');
    Route::delete('/Finding/delete/{id}', [FindingController::class, 'standardClausesDestroy'])->name('finding.delete');

    Route::resource('cluster-22000', Cluster22000Controller::class);
    Route::resource('category-22000', Category22000Controller::class);
    Route::resource('sub-category-22000', SubCategory22000Controller::class);
    Route::resource('iaf-md16-22000', IAFMD1622000Controller::class);

});

require __DIR__.'/auth.php';
