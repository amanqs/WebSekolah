<?php

namespace Tests\Feature;

use App\Models\Teacher;
use Database\Seeders\TeacherIdCardSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TeacherIdCardSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('migrate', ['--path' => 'database/settings']);
    }

    public function test_teacher_id_card_seeder_is_idempotent_updates_existing_and_renders_page(): void
    {
        // Seed placeholder rows matching live DB before update
        Teacher::create([
            'name' => 'Sudarni, S.Pd',
            'nip' => '197100000000',
            'position' => 'Kepala Sekolah',
            'type' => 'guru',
            'bio' => 'Lorem Ipsum',
            'order' => 1,
            'is_active' => true,
        ]);
        Teacher::create([
            'name' => 'Que Sierra Mentari Ammarkhan',
            'nip' => null,
            'position' => 'Tenaga Kependidikan',
            'type' => 'tendik',
            'bio' => 'Haha Hihi dulu gaskuuuuuu',
            'order' => 1,
            'is_active' => true,
        ]);

        // Run seeder twice to prove idempotency
        (new TeacherIdCardSeeder())->run();
        (new TeacherIdCardSeeder())->run();

        $this->assertEquals(26, Teacher::count());
        $this->assertEquals(18, Teacher::guru()->active()->count());
        $this->assertEquals(8, Teacher::tendik()->active()->count());

        $sudarni = Teacher::where('name', 'Sudarni, S.Pd.')->first();
        $this->assertNotNull($sudarni);
        $this->assertEquals('19730326 200701 2 008', $sudarni->nip);
        $this->assertStringNotContainsString('Lorem Ipsum', (string) $sudarni->bio);

        $que = Teacher::where('name', 'Que Sierra Mentari Ammarkhan')->first();
        $this->assertNotNull($que);
        $this->assertEquals('Tenaga Kependidikan (OS)', $que->position);
        $this->assertStringNotContainsString('Haha Hihi', (string) $que->bio);

        // Verify all 25 photo files exist on public disk, and Innayah portrait is upright (width < height)
        $photoCount = 0;
        foreach (Teacher::all() as $teacher) {
            if ($teacher->photo) {
                $photoCount++;
                $full = Storage::disk('public')->path($teacher->photo);
                $this->assertFileExists($full, "Missing photo file: {$teacher->photo}");
            }
        }
        $this->assertEquals(25, $photoCount);

        $innayahPath = Storage::disk('public')->path('teachers/innayah.jpg');
        $dims = getimagesize($innayahPath);
        $this->assertNotFalse($dims);
        $this->assertLessThan($dims[1], $dims[0], 'Innayah photo must be upright portrait (width < height)');

        // Render public /guru-staf pages cleanly
        $this->get('/guru-staf')
            ->assertStatus(200)
            ->assertSee('Sudarni, S.Pd.')
            ->assertSee('object-top');

        $this->get('/guru-staf?type=tendik')
            ->assertStatus(200)
            ->assertSee('Linda Suryanti')
            ->assertSee('Sunu Mahono')
            ->assertSee('Dedik Ardianto')
            ->assertSee('Que Sierra Mentari Ammarkhan');
    }
}
