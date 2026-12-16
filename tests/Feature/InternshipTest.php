<?php

namespace Tests\Feature;

use App\Filament\Resources\InternshipApplicationResource\Pages\ListInternshipApplications;
use App\Models\InternshipApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class InternshipTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::findOrCreate('admin', 'web');
        Role::findOrCreate('super_admin', 'web');
        Storage::fake('local');
    }

    private function payload(array $overrides = []): array
    {
        return array_replace([
            'full_name'  => 'Jane Doe',
            'email'      => 'jane@example.test',
            'phone'      => '+237 600000000',
            'profession' => 'nurse',
            'stage'      => 'qualified',
            'motivation' => 'I want to learn medical informatics.',
            'cv'         => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
            'consent'    => '1',
        ], $overrides);
    }

    public function test_page_renders_in_both_locales(): void
    {
        $this->get('/en/internship')->assertOk()->assertSee('Medical Informatics Academy');
        $this->get('/fr/internship')->assertOk()->assertSee('Postuler');
    }

    public function test_application_is_saved_with_a_private_cv(): void
    {
        $this->post('/en/internship', $this->payload())->assertRedirect('/en/internship');

        $application = InternshipApplication::sole();
        $this->assertSame('new', $application->status);
        Storage::disk('local')->assertExists($application->cv_path);
    }

    public function test_invalid_applications_are_rejected(): void
    {
        $this->post('/en/internship', $this->payload(['profession' => 'pilot', 'cv' => null, 'consent' => null]))
            ->assertSessionHasErrors(['profession', 'cv', 'consent']);

        $this->assertDatabaseCount('internship_applications', 0);
    }

    public function test_admin_sees_applications_in_the_panel(): void
    {
        $this->post('/en/internship', $this->payload());

        $admin = User::factory()->create(['is_active' => true]);
        $admin->assignRole('admin');
        $this->actingAs($admin);

        Livewire::test(ListInternshipApplications::class)
            ->assertCanSeeTableRecords(InternshipApplication::all())
            ->callTableAction('cv', InternshipApplication::sole())
            ->assertFileDownloaded();
    }
}
