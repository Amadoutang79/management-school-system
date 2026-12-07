<?php

use App\Models\Classroom;
use App\Models\AttendanceRecord;
use App\Models\AdmissionApplication;
use App\Models\Guardian;
use App\Models\SchoolFee;
use App\Models\Expense;
use App\Models\TimetableEntry;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Exam;
use App\Models\Book;
use App\Models\BookLoan;
use App\Models\StaffMember;
use App\Models\Equipment;
use App\Models\Announcement;
use App\Models\AnnouncementDelivery;
use Illuminate\Support\Facades\Mail;
use App\Mail\SchoolAnnouncementMail;
use App\Models\TransportRoute;
use App\Models\TransportAssignment;
use App\Models\CanteenMenu;
use App\Models\CanteenOrder;
use App\Models\CurriculumUnit;
use App\Models\SchoolSetting;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('requires authentication to access school records', function () {
    $this->get(route('students.index'))->assertRedirect(route('login'));
});

it('shows role-appropriate navigation and denies access to restricted modules', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);

    $this->actingAs($teacher)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Programmes scolaires')
        ->assertSee('Notes et évaluations')
        ->assertDontSee('Frais et paiements')
        ->assertDontSee('Utilisateurs et permissions');

    $this->get(route('settings.edit'))->assertForbidden();
    $this->get(route('finance.index'))->assertForbidden();
});

it('renders the dashboard and school management screens', function () {
    $this->actingAs(User::factory()->create());

    $classroom = Classroom::create(['name' => '6e A']);
    $student = Student::create(['name' => 'Awa Diop', 'classroom_id' => $classroom->id]);
    AttendanceRecord::create([
        'student_id' => $student->id,
        'date' => today()->toDateString(),
        'status' => 'absent',
    ]);

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertViewHas('absencesTodayCount', 1)
        ->assertSee('Parents et tuteurs')
        ->assertSee('Programmes scolaires')
        ->assertSee('Utilisateurs et permissions')
        ->assertSee('Gestion du blog')
        ->assertDontSee('À venir');

    foreach (['students', 'teachers', 'classrooms', 'subjects', 'grades'] as $resource) {
        $this->get(route($resource.'.index'))->assertOk();
        $this->get(route($resource.'.create'))->assertOk();
    }

    $this->get(route('attendances.index'))->assertOk();
    $this->get(route('attendances.create'))->assertOk();
    $this->get(route('admissions.index'))->assertOk();
    $this->get(route('admissions.create'))->assertOk();
    $this->get(route('reports.gradebook'))->assertOk();
    $this->get(route('reports.index'))->assertOk();
    $this->get(route('reports.export', ['type' => 'students']))
        ->assertOk()
        ->assertDownload('rapport-students-'.today()->startOfMonth()->toDateString().'-'.today()->toDateString().'.csv');
    $this->get(route('parents.index'))->assertOk();
    $this->get(route('parents.create'))->assertOk();
    $this->get(route('school-years.index'))->assertOk();
    $this->get(route('school-years.create'))->assertOk();
    $this->get(route('curriculum.index'))->assertOk();
    $this->get(route('curriculum.create'))->assertOk();
    $this->get(route('finance.index'))->assertOk();
    $this->get(route('finance.fees.create'))->assertOk();
    $this->get(route('finance.payments.create'))->assertOk();
    $this->get(route('expenses.index'))->assertOk();
    $this->get(route('expenses.create'))->assertOk();
    $this->get(route('timetables.index'))->assertOk();
    $this->get(route('timetables.create'))->assertOk();
    $this->get(route('exams.index'))->assertOk();
    $this->get(route('exams.create'))->assertOk();
    $this->get(route('library.index'))->assertOk();
    $this->get(route('library.books.create'))->assertOk();
    $this->get(route('library.loans.create'))->assertOk();
    $this->get(route('staff.index'))->assertOk();
    $this->get(route('staff.create'))->assertOk();
    $this->get(route('equipment.index'))->assertOk();
    $this->get(route('equipment.create'))->assertOk();
    $this->get(route('announcements.index'))->assertOk();
    $this->get(route('announcements.create'))->assertOk();
    $this->get(route('transport.index'))->assertOk();
    $this->get(route('transport.routes.create'))->assertOk();
    $this->get(route('transport.assignments.create'))->assertOk();
    $this->get(route('canteen.index'))->assertOk();
    $this->get(route('canteen.menus.create'))->assertOk();
    $this->get(route('canteen.orders.create'))->assertOk();
    $this->get(route('settings.edit'))->assertOk();
});

it('allows an authenticated user to create a student', function () {
    $user = User::factory()->create();
    $classroom = Classroom::create(['name' => '6e A', 'level' => '6e']);

    $this->actingAs($user)
        ->post(route('students.store'), [
            'name' => 'Amina Diallo',
            'email' => 'amina@example.test',
            'phone' => '0102030405',
            'classroom_id' => $classroom->id,
        ])
        ->assertRedirect(route('students.index'));

    $this->assertDatabaseHas('students', [
        'name' => 'Amina Diallo',
        'classroom_id' => $classroom->id,
    ]);
});

it('rejects grades outside the school scoring range', function () {
    $user = User::factory()->create();
    $classroom = Classroom::create(['name' => '5e B']);
    $student = Student::create(['name' => 'Moussa Ba', 'classroom_id' => $classroom->id]);
    $subject = \App\Models\Subject::create(['name' => 'Mathématiques']);

    $this->actingAs($user)
        ->post(route('grades.store'), [
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'score' => 21,
        ])
        ->assertSessionHasErrors('score');
});

it('records and updates attendance for every student in a class', function () {
    $user = User::factory()->create();
    $classroom = Classroom::create(['name' => '4e A']);
    $firstStudent = Student::create(['name' => 'Awa Diop', 'classroom_id' => $classroom->id]);
    $secondStudent = Student::create(['name' => 'Mamadou Sow', 'classroom_id' => $classroom->id]);
    $date = '2026-12-04';

    $this->actingAs($user)
        ->post(route('attendances.store'), [
            'classroom_id' => $classroom->id,
            'date' => $date,
            'records' => [
                $firstStudent->id => ['status' => 'present'],
                $secondStudent->id => ['status' => 'absent', 'justification' => 'Maladie'],
            ],
        ])
        ->assertRedirect(route('attendances.index', ['date' => $date, 'classroom_id' => $classroom->id]));

    $this->assertDatabaseHas('attendance_records', [
        'student_id' => $firstStudent->id,
        'date' => $date,
        'status' => 'present',
    ]);
    $this->assertDatabaseHas('attendance_records', [
        'student_id' => $secondStudent->id,
        'date' => $date,
        'status' => 'absent',
        'justification' => 'Maladie',
    ]);

    $this->actingAs($user)
        ->post(route('attendances.store'), [
            'classroom_id' => $classroom->id,
            'date' => $date,
            'records' => [
                $firstStudent->id => ['status' => 'late'],
                $secondStudent->id => ['status' => 'present'],
            ],
        ]);

    expect(AttendanceRecord::whereDate('date', $date)->count())->toBe(2);
    $this->assertDatabaseHas('attendance_records', [
        'student_id' => $firstStudent->id,
        'date' => $date,
        'status' => 'late',
    ]);
});

it('rejects attendance for students outside the selected class', function () {
    $user = User::factory()->create();
    $classroom = Classroom::create(['name' => '3e A']);
    $otherClassroom = Classroom::create(['name' => '3e B']);
    $student = Student::create(['name' => 'Fatou Ndiaye', 'classroom_id' => $otherClassroom->id]);

    $this->actingAs($user)
        ->post(route('attendances.store'), [
            'classroom_id' => $classroom->id,
            'date' => '2026-12-04',
            'records' => [
                $student->id => ['status' => 'absent'],
            ],
        ])
        ->assertSessionHasErrors('records');

    $this->assertDatabaseCount('attendance_records', 0);
});

it('approves an admission into a student record with an automatic matricule', function () {
    $user = User::factory()->create();
    $classroom = Classroom::create(['name' => '2nde A']);
    $application = AdmissionApplication::create([
        'student_name' => 'Mariam Fall',
        'birth_date' => '2010-03-15',
        'gender' => 'female',
        'email' => 'mariam@example.test',
        'guardian_name' => 'Aminata Fall',
        'guardian_phone' => '770000000',
        'classroom_id' => $classroom->id,
        'status' => 'pending',
    ]);

    $this->actingAs($user)
        ->post(route('admissions.approve', $application))
        ->assertRedirect(route('admissions.index'));

    $this->assertDatabaseHas('students', [
        'name' => 'Mariam Fall',
        'classroom_id' => $classroom->id,
        'guardian_name' => 'Aminata Fall',
        'status' => 'active',
    ]);
    $this->assertDatabaseHas('admission_applications', [
        'id' => $application->id,
        'status' => 'approved',
    ]);

    $student = Student::where('email', 'mariam@example.test')->firstOrFail();
    expect($student->registration_number)->toMatch('/^EL-\d{4}-\d{6}$/');
});

it('calculates weighted report averages and ranks students in a class', function () {
    $user = User::factory()->create();
    $classroom = Classroom::create(['name' => 'Terminale A']);
    $firstStudent = Student::create(['name' => 'Awa Diop', 'classroom_id' => $classroom->id]);
    $secondStudent = Student::create(['name' => 'Mamadou Sow', 'classroom_id' => $classroom->id]);
    $math = \App\Models\Subject::create(['name' => 'Mathématiques', 'coefficient' => 2]);
    $french = \App\Models\Subject::create(['name' => 'Français', 'coefficient' => 1]);
    \App\Models\Grade::create([
        'student_id' => $firstStudent->id,
        'subject_id' => $math->id,
        'score' => 16,
        'assessment_date' => '2026-12-01',
    ]);
    \App\Models\Grade::create([
        'student_id' => $firstStudent->id,
        'subject_id' => $french->id,
        'score' => 10,
        'assessment_date' => '2026-12-01',
    ]);
    expect($firstStudent->averageGrade())->toBe(14.0);
    \App\Models\Grade::create([
        'student_id' => $secondStudent->id,
        'subject_id' => $math->id,
        'score' => 12,
        'assessment_date' => '2026-12-01',
    ]);

    $this->actingAs($user)
        ->get(route('reports.gradebook', [
            'classroom_id' => $classroom->id,
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-31',
        ]))
        ->assertOk()
        ->assertSee('14.00')
        ->assertSee('1', false);
});

it('allows a guardian to be associated with multiple students', function () {
    $user = User::factory()->create();
    $classroom = Classroom::create(['name' => 'CM2 A']);
    $firstStudent = Student::create(['name' => 'Awa Diop', 'classroom_id' => $classroom->id]);
    $secondStudent = Student::create(['name' => 'Mamadou Sow', 'classroom_id' => $classroom->id]);

    $this->actingAs($user)
        ->post(route('parents.store'), [
            'name' => 'Aminata Diop',
            'phone' => '770000000',
            'email' => 'aminata@example.test',
            'student_ids' => [$firstStudent->id, $secondStudent->id],
        ])
        ->assertRedirect(route('parents.index'));

    $guardian = Guardian::with('students')->firstOrFail();
    expect($guardian->students)->toHaveCount(2);
    $this->assertDatabaseHas('guardian_student', [
        'guardian_id' => $guardian->id,
        'student_id' => $firstStudent->id,
    ]);
    $this->assertDatabaseHas('guardian_student', [
        'guardian_id' => $guardian->id,
        'student_id' => $secondStudent->id,
    ]);
});

it('keeps only one school year selected as current', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('school-years.store'), [
        'name' => '2025-2026',
        'starts_on' => '2025-09-01',
        'ends_on' => '2026-06-30',
        'status' => 'closed',
        'is_current' => '0',
    ])->assertRedirect(route('school-years.index'));

    $this->post(route('school-years.store'), [
        'name' => '2026-2027',
        'starts_on' => '2026-09-01',
        'ends_on' => '2027-06-30',
        'status' => 'open',
        'is_current' => '1',
    ])->assertRedirect(route('school-years.index'));

    $this->post(route('school-years.store'), [
        'name' => '2027-2028',
        'starts_on' => '2027-09-01',
        'ends_on' => '2028-06-30',
        'status' => 'open',
        'is_current' => '1',
    ])->assertRedirect(route('school-years.index'));

    $this->assertDatabaseHas('school_years', ['name' => '2026-2027', 'is_current' => 0]);
    $this->assertDatabaseHas('school_years', ['name' => '2027-2028', 'is_current' => 1]);
    expect(\App\Models\SchoolYear::where('is_current', true)->count())->toBe(1);
});

it('records partial school fee payments and prevents overpayment', function () {
    $user = User::factory()->create();
    $classroom = Classroom::create(['name' => 'CM1 A']);
    $student = Student::create(['name' => 'Ibrahima Ba', 'classroom_id' => $classroom->id]);
    $fee = SchoolFee::create([
        'name' => 'Inscription',
        'amount' => 100,
        'classroom_id' => $classroom->id,
    ]);

    $this->actingAs($user)
        ->post(route('finance.payments.store'), [
            'school_fee_id' => $fee->id,
            'student_id' => $student->id,
            'amount' => 60,
            'paid_at' => '2026-12-04',
            'method' => 'cash',
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('fee_payments', [
        'school_fee_id' => $fee->id,
        'student_id' => $student->id,
        'amount' => 60,
        'receipt_number' => 'REC-2026-000001',
    ]);

    $this->post(route('finance.payments.store'), [
        'school_fee_id' => $fee->id,
        'student_id' => $student->id,
        'amount' => 50,
        'paid_at' => '2026-12-04',
        'method' => 'cash',
    ])->assertSessionHasErrors('amount');

    expect((float) \App\Models\FeePayment::where('student_id', $student->id)->sum('amount'))->toBe(60.0);
});

it('records and updates school expenses', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('expenses.store'), [
            'category' => 'Fournitures',
            'description' => 'Cahiers pour la classe',
            'amount' => 25.50,
            'spent_at' => '2026-12-04',
            'vendor' => 'Librairie centrale',
            'reference' => 'FAC-123',
        ])
        ->assertRedirect(route('expenses.index'));

    $expense = Expense::firstOrFail();
    $this->assertDatabaseHas('expenses', [
        'id' => $expense->id,
        'recorded_by' => $user->id,
        'amount' => 25.50,
    ]);

    $this->actingAs($user)
        ->put(route('expenses.update', $expense), [
            'category' => 'Entretien',
            'amount' => 30,
            'spent_at' => '2026-12-04',
        ])
        ->assertRedirect(route('expenses.index'));

    expect($expense->fresh()->category)->toBe('Entretien');
});

it('rejects overlapping timetable entries for the same class', function () {
    $user = User::factory()->create();
    $classroom = Classroom::create(['name' => '6e B']);
    $teacher = Teacher::create(['name' => 'M. Diop']);
    $firstSubject = Subject::create(['name' => 'Mathématiques']);
    $secondSubject = Subject::create(['name' => 'Français']);
    TimetableEntry::create([
        'classroom_id' => $classroom->id,
        'subject_id' => $firstSubject->id,
        'teacher_id' => $teacher->id,
        'day_of_week' => 1,
        'starts_at' => '08:00',
        'ends_at' => '09:00',
        'room' => 'A1',
    ]);

    $this->actingAs($user)
        ->post(route('timetables.store'), [
            'classroom_id' => $classroom->id,
            'subject_id' => $secondSubject->id,
            'teacher_id' => $teacher->id,
            'day_of_week' => 1,
            'starts_at' => '08:30',
            'ends_at' => '09:30',
            'room' => 'A2',
        ])
        ->assertSessionHasErrors('classroom_id');

    expect(TimetableEntry::count())->toBe(1);
});

it('schedules an exam and rejects overlapping exams for the same class', function () {
    $user = User::factory()->create();
    $classroom = Classroom::create(['name' => '4e B']);
    $subject = Subject::create(['name' => 'Sciences']);
    $otherSubject = Subject::create(['name' => 'Histoire']);
    $examData = [
        'session' => 'Session normale',
        'classroom_id' => $classroom->id,
        'exam_date' => '2026-12-10',
        'starts_at' => '09:00',
        'ends_at' => '10:00',
        'room' => 'B2',
    ];

    $this->actingAs($user)
        ->post(route('exams.store'), $examData + ['name' => 'Sciences', 'subject_id' => $subject->id])
        ->assertRedirect(route('exams.index'));

    $this->post(route('exams.store'), $examData + ['name' => 'Histoire', 'subject_id' => $otherSubject->id])
        ->assertSessionHasErrors('classroom_id');

    expect(Exam::count())->toBe(1);
    $exam = Exam::firstOrFail();
    $student = Student::create(['name' => 'Binta Ba', 'classroom_id' => $classroom->id]);

    $this->post(route('grades.store'), [
        'student_id' => $student->id,
        'subject_id' => $subject->id,
        'exam_id' => $exam->id,
        'score' => 15,
        'assessment_date' => '2026-12-10',
    ])->assertRedirect(route('grades.index'));

    $this->assertDatabaseHas('grades', [
        'student_id' => $student->id,
        'exam_id' => $exam->id,
        'score' => 15,
    ]);

    $this->post(route('exams.publish', $exam))
        ->assertRedirect(route('exams.index'));
    expect($exam->fresh()->status)->toBe('published');
});

it('tracks library loans, prevents borrowing unavailable copies and records returns', function () {
    $user = User::factory()->create();
    $student = Student::create(['name' => 'Adama Kane']);
    $book = Book::create(['title' => 'Manuel de lecture', 'copies_total' => 1]);
    $loanData = [
        'book_id' => $book->id,
        'student_id' => $student->id,
        'loaned_at' => '2026-12-01',
        'due_at' => '2026-12-15',
    ];

    $this->actingAs($user)
        ->post(route('library.loan'), $loanData)
        ->assertRedirect(route('library.index'));

    $this->post(route('library.loan'), $loanData)
        ->assertSessionHasErrors('book_id');

    $loan = BookLoan::firstOrFail();
    $this->post(route('library.loans.return', $loan))
        ->assertRedirect(route('library.index'));

    expect($loan->fresh()->returned_at->toDateString())->toBe(today()->toDateString());
});

it('records staff, equipment and targeted announcements', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('staff.store'), [
        'name' => 'Ousmane Diallo',
        'position' => 'Secrétaire',
        'department' => 'Administration',
        'status' => 'active',
    ])->assertRedirect(route('staff.index'));

    $this->post(route('equipment.store'), [
        'name' => 'Ordinateur portable',
        'category' => 'Informatique',
        'quantity' => 3,
        'condition' => 'good',
    ])->assertRedirect(route('equipment.index'));

    $this->post(route('announcements.store'), [
        'title' => 'Réunion des parents',
        'body' => 'La réunion aura lieu vendredi.',
        'audience' => 'parents',
        'status' => 'published',
    ])->assertRedirect(route('announcements.index'));

    expect(StaffMember::count())->toBe(1)
        ->and(Equipment::count())->toBe(1)
        ->and(Announcement::where('audience', 'parents')->where('status', 'published')->count())->toBe(1);
});

it('sends published announcements to matching email contacts without resending duplicates', function () {
    Mail::fake();
    $user = User::factory()->create();
    \App\Models\Guardian::create([
        'name' => 'Aminata Fall',
        'email' => 'parent@example.test',
    ]);
    $announcement = Announcement::create([
        'title' => 'Réunion des parents',
        'body' => 'La réunion aura lieu vendredi.',
        'audience' => 'parents',
        'status' => 'published',
        'created_by' => $user->id,
    ]);

    $this->actingAs($user)
        ->post(route('announcements.send', $announcement))
        ->assertRedirect(route('announcements.edit', $announcement))
        ->assertSessionHas('status', '1 courriel(s) envoyé(s).');

    $this->assertDatabaseHas('announcement_deliveries', [
        'announcement_id' => $announcement->id,
        'email' => 'parent@example.test',
    ]);
    Mail::assertSent(SchoolAnnouncementMail::class, 1);

    $this->post(route('announcements.send', $announcement))
        ->assertSessionHas('status', 'Tous les destinataires ont déjà reçu cette annonce.');
    Mail::assertSent(SchoolAnnouncementMail::class, 1);
    expect(AnnouncementDelivery::count())->toBe(1);
});

it('enforces transport capacity and canteen serving limits', function () {
    $user = User::factory()->create();
    $student = Student::create(['name' => 'Mamadou Gueye']);
    $route = TransportRoute::create([
        'name' => 'Circuit Nord',
        'stops' => 'Marché, École',
        'capacity' => 1,
        'monthly_fee' => 15,
    ]);

    $this->actingAs($user)->post(route('transport.assignments.store'), [
        'transport_route_id' => $route->id,
        'student_id' => $student->id,
        'pickup_stop' => 'Marché',
    ])->assertRedirect(route('transport.index'));
    expect(TransportAssignment::count())->toBe(1);

    $secondStudent = Student::create(['name' => 'Aissatou Ndiaye']);
    $this->post(route('transport.assignments.store'), [
        'transport_route_id' => $route->id,
        'student_id' => $secondStudent->id,
        'pickup_stop' => 'École',
    ])->assertSessionHasErrors('transport_route_id');

    $menu = CanteenMenu::create([
        'name' => 'Déjeuner',
        'menu_date' => today()->addDay()->toDateString(),
        'price' => 5,
        'servings_total' => 1,
    ]);
    $this->post(route('canteen.orders.store'), [
        'canteen_menu_id' => $menu->id,
        'student_id' => $student->id,
        'quantity' => 1,
        'amount_paid' => 5,
    ])->assertRedirect(route('canteen.index'));
    expect(CanteenOrder::count())->toBe(1);

    $this->post(route('canteen.orders.store'), [
        'canteen_menu_id' => $menu->id,
        'student_id' => $secondStudent->id,
        'quantity' => 1,
        'amount_paid' => 5,
    ])->assertSessionHasErrors('quantity');
});

it('summarizes enrollment, attendance and finances for a selected period', function () {
    $user = User::factory()->create();
    $classroom = Classroom::create(['name' => 'CE2 A']);
    $present = Student::create(['name' => 'Saliou Ba', 'classroom_id' => $classroom->id]);
    $absent = Student::create(['name' => 'Ndeye Fall', 'classroom_id' => $classroom->id]);
    AttendanceRecord::create(['student_id' => $present->id, 'date' => today()->toDateString(), 'status' => 'present']);
    AttendanceRecord::create(['student_id' => $absent->id, 'date' => today()->toDateString(), 'status' => 'absent']);

    $fee = SchoolFee::create(['name' => 'Scolarité', 'amount' => 100]);
    \App\Models\FeePayment::create([
        'school_fee_id' => $fee->id,
        'student_id' => $present->id,
        'amount' => 20,
        'paid_at' => today()->toDateString(),
        'method' => 'cash',
    ]);
    Expense::create([
        'category' => 'Entretien',
        'amount' => 5,
        'spent_at' => today()->toDateString(),
    ]);

    $this->actingAs($user)
        ->get(route('reports.index', [
            'start_date' => today()->toDateString(),
            'end_date' => today()->toDateString(),
        ]))
        ->assertOk()
        ->assertViewHas('studentsTotal', 2)
        ->assertViewHas('attendanceRate', 50.0)
        ->assertSee('Solde net de la période');
});

it('updates school identity and grading settings', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put(route('settings.update'), [
            'name' => 'École des Baobabs',
            'email' => 'contact@baobabs.test',
            'phone' => '770000000',
            'address' => 'Dakar',
            'currency' => 'XOF',
            'grading_max' => 20,
        ])
        ->assertRedirect(route('settings.edit'));

    $this->assertDatabaseHas('school_settings', [
        'name' => 'École des Baobabs',
        'email' => 'contact@baobabs.test',
        'currency' => 'XOF',
    ]);
    expect(SchoolSetting::first()->grading_max)->toBe(20);
});

it('creates and updates a school curriculum unit', function () {
    $user = User::factory()->create();
    $classroom = Classroom::create(['name' => '6e C']);
    $subject = Subject::create(['name' => 'Sciences']);
    $schoolYear = \App\Models\SchoolYear::create([
        'name' => '2026-2027',
        'starts_on' => '2026-09-01',
        'ends_on' => '2027-06-30',
        'is_current' => true,
        'status' => 'open',
    ]);

    $data = [
        'classroom_id' => $classroom->id,
        'subject_id' => $subject->id,
        'school_year_id' => $schoolYear->id,
        'title' => 'Les états de la matière',
        'period' => 'Trimestre 1',
        'sequence' => 1,
        'hours' => 4,
        'learning_objectives' => 'Identifier les états de la matière.',
        'content' => 'Observer et décrire les changements d’état.',
        'assessment_methods' => 'Exercice en classe',
        'status' => 'published',
    ];

    $this->actingAs($user)
        ->post(route('curriculum.store'), $data)
        ->assertRedirect(route('curriculum.index'));

    $unit = CurriculumUnit::firstOrFail();
    $this->assertDatabaseHas('curriculum_units', [
        'id' => $unit->id,
        'created_by' => $user->id,
        'title' => 'Les états de la matière',
    ]);

    $this->put(route('curriculum.update', $unit), array_replace($data, ['title' => 'Une mise à jour']))
        ->assertRedirect(route('curriculum.index'));

    expect($unit->fresh()->title)->toBe('Une mise à jour');

    SchoolSetting::first()->update(['grading_max' => 10]);
    $student = Student::create(['name' => 'Ibrahima Diallo']);
    $subject = Subject::create(['name' => 'Géographie']);
    $this->post(route('grades.store'), [
        'student_id' => $student->id,
        'subject_id' => $subject->id,
        'score' => 11,
    ])->assertSessionHasErrors('score');
});
