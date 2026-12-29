<?php

namespace Tests\Feature;

use App\Models\Coordinator;
use App\Models\QuoteRequest;
use App\Models\TrainingNomination;
use App\Services\Website\Initiative\NomineesSheet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;
use ZipArchive;

class TrainingInitiativeTest extends TestCase
{
    use RefreshDatabase;

    private const PERSON = [
        'first_name' => 'محمد', 'father_name' => 'عبدالله', 'grandfather_name' => 'سعد', 'last_name' => 'العتيبي',
        'national_id' => '1098765432', 'nationality' => 'سعودي', 'email' => 'm@example.test', 'phone' => '0555123456',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('local');
    }

    public function test_the_page_shows_the_form_and_the_featured_courses(): void
    {
        $this->get('/training-initiative')->assertOk()
            ->assertSee('مبادرة التدريب للجميع')
            ->assertSee('نموذج الترشيح الجماعي')
            ->assertSee('nominees-template.xlsx')
            ->assertSee('data-flag="/images/auth/flags/flag-sa.svg"', false)
            ->assertSee(route('initiative.nominations.store'))
            ->assertSee(route('initiative.quotes.store'));
    }

    public function test_the_home_page_links_to_the_initiative(): void
    {
        $this->get('/')->assertOk()->assertSee('/training-initiative');
    }

    public function test_typed_nominees_are_saved(): void
    {
        $this->nominate(['nominees' => [self::PERSON, ['national_id' => '١٠٩٨٧٦٥٤٣٣'] + self::PERSON]])->assertCreated();

        $nomination = TrainingNomination::with('nominees')->sole();
        $this->assertSame('pmp', $nomination->course_slug);
        $this->assertSame('501234567', $nomination->phone);
        $this->assertSame(['1098765432', '1098765433'], $nomination->nominees->pluck('national_id')->all());
        $this->assertSame('555123456', $nomination->nominees[0]->phone);
        Storage::disk('local')->assertExists($nomination->logo_path);
    }

    public function test_a_new_coordinator_goes_on_to_create_the_password(): void
    {
        $next = $this->nominate(['nominees' => [self::PERSON]])->assertCreated()->json('next');
        $coordinator = Coordinator::sole();
        $this->assertStringContainsString('/coordinator/create-password/', $next);
        $this->get($next)->assertOk()->assertSee('إنشاء كلمة المرور');

        // an account that already has a password can't be taken over by sending the form again with its email
        $coordinator->update(['password' => 'OldSecret1']);
        $this->nominate(['nominees' => [self::PERSON]])->assertCreated()->assertJsonPath('next', null);
        $this->assertDatabaseCount('coordinators', 1);
    }

    public function test_the_password_link_can_be_emailed_instead(): void
    {
        config(['initiative.password_step' => 'email', 'mail.default' => 'array']);
        $this->nominate(['nominees' => [self::PERSON]])->assertCreated()->assertJsonPath('next', null);
        $this->assertCount(1, Mail::mailer('array')->getSymfonyTransport()->messages());
    }

    public function test_nominees_are_read_from_the_excel_file(): void
    {
        $file = $this->sheet([$this->row(), $this->row(['national_id' => '1098765433'])]);

        $this->nominate(['entry_method' => 'file', 'nominees_file' => $file])->assertCreated();

        $this->assertSame(2, TrainingNomination::sole()->nominees()->count());
        $this->assertDatabaseHas('training_nominees', ['first_name' => 'محمد', 'last_name' => 'العتيبي', 'phone' => '555123456']);
    }

    public function test_the_centre_file_without_nationality_is_accepted(): void
    {
        $header = ['رقم الهوية', 'الاسم الاول', 'الاسم الثاني', 'الاسم الثالث', 'الاسم الاخير', 'البريد الالكتروني', 'رقم الجوال'];
        $file = $this->sheet([array_slice($this->row(), 0, 7)], $header);

        $this->nominate(['entry_method' => 'file', 'nominees_file' => $file])->assertCreated();
        $this->assertDatabaseHas('training_nominees', [
            'national_id' => '1098765432', 'father_name' => 'عبدالله', 'grandfather_name' => 'سعد', 'email' => 'm@example.test', 'nationality' => null,
        ]);

        // typed in the page, the nationality is still required
        $this->nominate(['nominees' => [['nationality' => ''] + self::PERSON]])
            ->assertStatus(422)->assertJsonValidationErrors('nominees.0.nationality');
    }

    public function test_the_first_version_of_the_template_is_still_accepted(): void
    {
        $header = ['الاسم الأول (بالعربي)', 'اسم الأب (بالعربي)', 'اسم الجد (بالعربي)', 'الاسم الأخير (بالعربي)', 'رقم الهوية', 'الجنسية', 'البريد الإلكتروني', 'رقم الجوال'];
        $this->nominate(['entry_method' => 'file', 'nominees_file' => $this->sheet([array_values(self::PERSON)], $header)])->assertCreated();
        $this->assertDatabaseHas('training_nominees', ['father_name' => 'عبدالله', 'grandfather_name' => 'سعد', 'nationality' => 'سعودي']);
    }

    public function test_errors_in_the_excel_file_name_the_row(): void
    {
        $file = $this->sheet([$this->row(), $this->row(['national_id' => '12'])]);

        $this->nominate(['entry_method' => 'file', 'nominees_file' => $file])
            ->assertStatus(422)
            ->assertJsonPath('errors', ['nominees.1.national_id' => ['الصف 3: رقم الهوية غير صحيح.']]);
        $this->assertDatabaseCount('training_nominations', 0);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_a_sheet_without_the_template_columns_is_refused(): void
    {
        $this->nominate(['entry_method' => 'file', 'nominees_file' => $this->sheet([['x']], ['الاسم'])])
            ->assertStatus(422)->assertJsonValidationErrors('nominees_file');
        $this->nominate(['entry_method' => 'file', 'nominees_file' => UploadedFile::fake()->createWithContent('a.xlsx', 'text')])
            ->assertStatus(422)->assertJsonValidationErrors('nominees_file');
        $this->nominate(['entry_method' => 'file'])
            ->assertStatus(422)->assertJsonValidationErrors('nominees_file');
    }

    public function test_missing_and_wrong_details_are_refused(): void
    {
        $this->postJson('/training-initiative/nominations')->assertStatus(422)->assertJsonValidationErrors([
            'entity_name', 'coordinator_name', 'email', 'phone', 'logo', 'course', 'entry_method', 'confirm',
        ]);
        $this->nominate(['nominees' => []])->assertStatus(422)->assertJsonValidationErrors('nominees');
        $this->nominate(['nominees' => [self::PERSON, self::PERSON]])->assertStatus(422)->assertJsonValidationErrors('nominees.1.national_id');
        $this->nominate(['course' => 'nope', 'phone' => '123'])->assertStatus(422)->assertJsonValidationErrors(['course', 'phone']);
        $this->nominate(['logo' => UploadedFile::fake()->create('logo.svg', 5, 'image/svg+xml')])->assertStatus(422)->assertJsonValidationErrors('logo');
        $this->assertDatabaseCount('training_nominations', 0);
    }

    public function test_the_ready_template_has_every_column(): void
    {
        // a file with only the headings is recognised, then refused because it is empty
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('الملف لا يحتوي على بيانات موظفين.');
        (new NomineesSheet())->read(public_path('assets/website/files/nominees-template.xlsx'));
    }

    public function test_quote_requests_are_saved(): void
    {
        $data = [
            'name' => 'سارة', 'job' => 'مديرة تدريب', 'company' => 'شركة', 'field' => 'تقنية', 'phone' => '٠٥٠١٢٣٤٥٦٧',
            'count' => '١٠', 'course' => 'pmp', 'date' => '', 'method' => 'أونلاين',
        ];
        $this->postJson('/training-initiative/quotes', $data)->assertCreated();
        $this->postJson('/training-initiative/quotes', ['method' => 'حضوري'] + $data)->assertStatus(422)->assertJsonValidationErrors('city');

        $quote = QuoteRequest::sole();
        $this->assertSame('501234567', $quote->phone);
        $this->assertEquals(10, $quote->trainees_count);
        $this->assertNull($quote->city);
    }

    public function test_course_pages_have_the_quote_dialog_with_their_course_chosen(): void
    {
        foreach (array_keys(require resource_path('data/course-details.php')) as $slug) {
            $this->get('/courses/' . $slug)->assertOk()
                ->assertSee('action="' . route('initiative.quotes.store') . '"', false)
                ->assertSee('id="request-done"', false)
                ->assertSee('<option value="' . $slug . '" selected>', false);
        }
    }

    private function nominate(array $data = [])
    {
        return $this->post('/training-initiative/nominations', $data + [
            'entity_name' => 'جهة', 'coordinator_name' => 'منسق', 'email' => 'c@example.test', 'phone' => '0501234567',
            'logo' => UploadedFile::fake()->image('logo.png'), 'course' => 'pmp', 'entry_method' => 'manual',
            'nominees' => [self::PERSON], 'confirm' => '1',
        ], ['Accept' => 'application/json']);
    }

    /** One employee in the order of the template columns */
    private function row(array $data = []): array
    {
        return array_values(array_replace(NomineesSheet::COLUMNS, self::PERSON, $data));
    }

    /** The ready template with rows typed in it */
    private function sheet(array $rows, ?array $header = null): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'nominees');
        copy(public_path('assets/website/files/nominees-template.xlsx'), $path);
        $xml = '';
        foreach ([$header ?? array_values(NomineesSheet::COLUMNS), ...$rows] as $r => $cells) {
            $xml .= '<row r="' . ($r + 1) . '">';
            foreach ($cells as $c => $value) {
                $xml .= '<c r="' . chr(65 + $c) . ($r + 1) . '" t="inlineStr"><is><t>' . $value . '</t></is></c>';
            }
            $xml .= '</row>';
        }
        $zip = new ZipArchive();
        $zip->open($path);
        $sheet = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->addFromString('xl/worksheets/sheet1.xml', preg_replace('#<sheetData>.*</sheetData>#s', '<sheetData>' . $xml . '</sheetData>', $sheet));
        $zip->close();
        $content = file_get_contents($path);
        unlink($path);

        return UploadedFile::fake()->createWithContent('nominees.xlsx', $content);
    }
}
