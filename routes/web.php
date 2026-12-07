<?php

use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\StaffMemberController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\TransportController;
use App\Http\Controllers\VehicleMaintenanceController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\StaffLeaveController;
use App\Http\Controllers\CanteenController;
use App\Http\Controllers\SchoolSettingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SchoolYearController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\PublicContactController;
use App\Http\Controllers\CurriculumController;
use App\Http\Controllers\BlogArticleController;
use App\Http\Controllers\PublicBlogController;
use App\Models\BlogArticle;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', [
        'latestArticles' => BlogArticle::publiclyVisible()->orderByDesc('published_at')->limit(3)->get(),
    ]);
})->name('home');

Route::post('/contact', [PublicContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');
Route::get('/blog', [PublicBlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{article:slug}', [PublicBlogController::class, 'show'])->name('blog.show');

Route::get('/dashboard', DashboardController::class)->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('students', StudentController::class)->except('show')->middleware('can:manage-students');
    Route::resource('parents', GuardianController::class)->except('show')->middleware('can:manage-parents');
    Route::resource('school-years', SchoolYearController::class)->except('show')->middleware('can:manage-school-years');
    Route::resource('curriculum', CurriculumController::class)->except('show')->middleware('can:manage-curriculum');
    Route::resource('admin/blog', BlogArticleController::class)
        ->except('show')
        ->parameters(['blog' => 'article'])
        ->names('admin.blog')
        ->middleware('can:manage-blog');
    Route::resource('users', UserController::class)->except('show')->middleware('can:manage-users');
    Route::get('/finance/fees/create', [FinanceController::class, 'createFee'])->name('finance.fees.create')->middleware('can:manage-finance');
    Route::post('/finance/fees', [FinanceController::class, 'storeFee'])->name('finance.fees.store')->middleware('can:manage-finance');
    Route::get('/finance/payments/create', [FinanceController::class, 'createPayment'])->name('finance.payments.create')->middleware('can:manage-finance');
    Route::post('/finance/payments', [FinanceController::class, 'storePayment'])->name('finance.payments.store')->middleware('can:manage-finance');
    Route::get('/finance/receipts/{payment}', [FinanceController::class, 'receipt'])->name('finance.receipt')->middleware('can:manage-finance');
    Route::get('/finance', [FinanceController::class, 'index'])->name('finance.index')->middleware('can:manage-finance');
    Route::resource('expenses', ExpenseController::class)->except('show')->middleware('can:manage-expenses');
    Route::resource('timetables', TimetableController::class)->except('show')->middleware('can:manage-timetables');
    Route::resource('exams', ExamController::class)->except('show')->middleware('can:manage-exams');
    Route::post('/exams/{exam}/publish', [ExamController::class, 'publish'])->name('exams.publish')->middleware('can:manage-exams');
    Route::get('/library', [LibraryController::class, 'index'])->name('library.index')->middleware('can:manage-library');
    Route::get('/library/books/create', [LibraryController::class, 'create'])->name('library.books.create')->middleware('can:manage-library');
    Route::post('/library/books', [LibraryController::class, 'store'])->name('library.books.store')->middleware('can:manage-library');
    Route::get('/library/loans/create', [LibraryController::class, 'loanForm'])->name('library.loans.create')->middleware('can:manage-library');
    Route::post('/library/loans', [LibraryController::class, 'loan'])->name('library.loan')->middleware('can:manage-library');
    Route::post('/library/loans/{loan}/return', [LibraryController::class, 'return'])->name('library.loans.return')->middleware('can:manage-library');
    Route::resource('staff', StaffMemberController::class)->except('show')->middleware('can:manage-staff');
    Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index')->middleware('can:manage-payroll');
    Route::get('/payroll/create', [PayrollController::class, 'create'])->name('payroll.create')->middleware('can:manage-payroll');
    Route::post('/payroll', [PayrollController::class, 'store'])->name('payroll.store')->middleware('can:manage-payroll');
    Route::post('/payroll/{payment}/mark-paid', [PayrollController::class, 'markPaid'])->name('payroll.mark-paid')->middleware('can:manage-payroll');
    Route::get('/staff-leaves', [StaffLeaveController::class, 'index'])->name('staff-leaves.index')->middleware('can:manage-staff-leaves');
    Route::get('/staff-leaves/create', [StaffLeaveController::class, 'create'])->name('staff-leaves.create')->middleware('can:manage-staff-leaves');
    Route::post('/staff-leaves', [StaffLeaveController::class, 'store'])->name('staff-leaves.store')->middleware('can:manage-staff-leaves');
    Route::post('/staff-leaves/{staffLeave}/decide', [StaffLeaveController::class, 'decide'])->name('staff-leaves.decide')->middleware('can:manage-staff-leaves');
    Route::resource('equipment', EquipmentController::class)->except('show')->middleware('can:manage-equipment');
    Route::resource('announcements', AnnouncementController::class)->except('show')->middleware('can:manage-announcements');
    Route::post('/announcements/{announcement}/send', [AnnouncementController::class, 'send'])->name('announcements.send')->middleware('can:manage-announcements');
    Route::get('/transport', [TransportController::class, 'index'])->name('transport.index')->middleware('can:manage-transport');
    Route::get('/transport/routes/create', [TransportController::class, 'createRoute'])->name('transport.routes.create')->middleware('can:manage-transport');
    Route::post('/transport/routes', [TransportController::class, 'storeRoute'])->name('transport.routes.store')->middleware('can:manage-transport');
    Route::get('/transport/assignments/create', [TransportController::class, 'createAssignment'])->name('transport.assignments.create')->middleware('can:manage-transport');
    Route::post('/transport/assignments', [TransportController::class, 'storeAssignment'])->name('transport.assignments.store')->middleware('can:manage-transport');
    Route::get('/transport/maintenance', [VehicleMaintenanceController::class, 'index'])->name('transport.maintenance.index')->middleware('can:manage-transport');
    Route::get('/transport/maintenance/create', [VehicleMaintenanceController::class, 'create'])->name('transport.maintenance.create')->middleware('can:manage-transport');
    Route::post('/transport/maintenance', [VehicleMaintenanceController::class, 'store'])->name('transport.maintenance.store')->middleware('can:manage-transport');
    Route::post('/transport/maintenance/{maintenance}/complete', [VehicleMaintenanceController::class, 'complete'])->name('transport.maintenance.complete')->middleware('can:manage-transport');
    Route::get('/canteen', [CanteenController::class, 'index'])->name('canteen.index')->middleware('can:manage-canteen');
    Route::get('/canteen/menus/create', [CanteenController::class, 'createMenu'])->name('canteen.menus.create')->middleware('can:manage-canteen');
    Route::post('/canteen/menus', [CanteenController::class, 'storeMenu'])->name('canteen.menus.store')->middleware('can:manage-canteen');
    Route::get('/canteen/orders/create', [CanteenController::class, 'createOrder'])->name('canteen.orders.create')->middleware('can:manage-canteen');
    Route::post('/canteen/orders', [CanteenController::class, 'storeOrder'])->name('canteen.orders.store')->middleware('can:manage-canteen');
    Route::get('/settings', [SchoolSettingController::class, 'edit'])->name('settings.edit')->middleware('can:manage-settings');
    Route::put('/settings', [SchoolSettingController::class, 'update'])->name('settings.update')->middleware('can:manage-settings');
    Route::resource('teachers', TeacherController::class)->except('show')->middleware('can:manage-teachers');
    Route::resource('classrooms', ClassroomController::class)->except('show')->middleware('can:manage-classrooms');
    Route::resource('subjects', SubjectController::class)->except('show')->middleware('can:manage-subjects');
    Route::resource('grades', GradeController::class)->except('show')->middleware('can:manage-grades');
    Route::resource('attendances', AttendanceController::class)->only(['index', 'create', 'store'])->middleware('can:manage-attendances');
    Route::get('/admissions', [AdmissionController::class, 'index'])->name('admissions.index')->middleware('can:manage-admissions');
    Route::get('/admissions/create', [AdmissionController::class, 'create'])->name('admissions.create')->middleware('can:manage-admissions');
    Route::post('/admissions', [AdmissionController::class, 'store'])->name('admissions.store')->middleware('can:manage-admissions');
    Route::post('/admissions/{admission}/approve', [AdmissionController::class, 'approve'])->name('admissions.approve')->middleware('can:manage-admissions');
    Route::post('/admissions/{admission}/reject', [AdmissionController::class, 'reject'])->name('admissions.reject')->middleware('can:manage-admissions');
    Route::get('/reports/gradebook', [ReportController::class, 'gradebook'])->name('reports.gradebook')->middleware('can:manage-grade-reports');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export')->middleware('can:manage-reports');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index')->middleware('can:manage-reports');
});

require __DIR__.'/auth.php';
