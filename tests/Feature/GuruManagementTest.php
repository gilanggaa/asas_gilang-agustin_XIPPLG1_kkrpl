<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\Mapel;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GuruManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('tbl_mapel', function (Blueprint $table): void {
            $table->string('id_mapel', 10)->primary();
            $table->string('nama_mapel', 100)->nullable();
        });

        Schema::create('tbl_guru', function (Blueprint $table): void {
            $table->string('id_guru', 10)->primary();
            $table->string('nip', 18);
            $table->string('nama_guru', 30);
            $table->string('id_mapel', 10)->nullable();
            $table->string('foto');
            $table->foreign('id_mapel')->references('id_mapel')->on('tbl_mapel');
        });
    }

    public function test_authenticated_user_sees_gurus_from_the_database(): void
    {
        $mapel = Mapel::factory()->create(['nama_mapel' => 'Matematika']);
        $guru = Guru::factory()->create([
            'nama_guru' => 'Dewi Puspita',
            'nip' => '198712342020012001',
            'id_mapel' => $mapel->id_mapel,
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('data_guru'))
            ->assertOk()
            ->assertSeeText($guru->nama_guru)
            ->assertSeeText($guru->nip)
            ->assertSeeText('Matematika');
    }

    public function test_authenticated_user_can_open_the_add_guru_form(): void
    {
        Mapel::factory()->create(['nama_mapel' => 'Matematika']);

        $this->actingAs(User::factory()->create())
            ->get(route('data_guru.create'))
            ->assertOk()
            ->assertSee('Tambah guru')
            ->assertSee('name="nama_guru"', false)
            ->assertSee('name="nip"', false)
            ->assertSee('name="mapel"', false)
            ->assertSee('name="foto"', false)
            ->assertSee('Matematika');
    }

    public function test_authenticated_user_can_create_a_guru_record(): void
    {
        Storage::fake('public');
        $mapel = Mapel::factory()->create(['nama_mapel' => 'Matematika']);

        $this->actingAs(User::factory()->create())
            ->post(route('data_guru.store'), [
                'nama_guru' => 'Dewi Puspita',
                'nip' => '198712342020012001',
                'mapel' => 'Matematika',
                'foto' => UploadedFile::fake()->image('dewi.png'),
            ])
            ->assertRedirect(route('data_guru'))
            ->assertSessionHas('success', 'Data guru berhasil ditambahkan.');

        $guru = Guru::query()->where('nip', '198712342020012001')->firstOrFail();

        $this->assertDatabaseHas('tbl_guru', [
            'nama_guru' => 'Dewi Puspita',
            'nip' => '198712342020012001',
            'id_mapel' => $mapel->id_mapel,
        ]);
        $this->assertSame('Matematika', $guru->mapel->nama_mapel);
        Storage::disk('public')->assertExists($guru->foto);

        $this->assertDatabaseHas('tbl_mapel', [
            'id_mapel' => $mapel->id_mapel,
            'nama_mapel' => 'Matematika',
        ]);
        $this->assertDatabaseCount('tbl_mapel', 1);
    }

    public function test_authenticated_user_can_create_a_new_subject_when_saving_a_guru(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->post(route('data_guru.store'), [
                'nama_guru' => 'Dewi Puspita',
                'nip' => '198712342020012001',
                'mapel' => 'Matematika',
                'foto' => UploadedFile::fake()->image('dewi.png'),
            ])
            ->assertRedirect(route('data_guru'))
            ->assertSessionHas('success', 'Data guru berhasil ditambahkan.');

        $guru = Guru::query()->where('nip', '198712342020012001')->firstOrFail();

        $this->assertDatabaseHas('tbl_guru', [
            'nama_guru' => 'Dewi Puspita',
            'nip' => '198712342020012001',
            'id_mapel' => $guru->id_mapel,
        ]);
        $this->assertDatabaseHas('tbl_mapel', ['nama_mapel' => 'Matematika']);
    }

    public function test_duplicate_nip_is_rejected_without_creating_a_guru(): void
    {
        $mapel = Mapel::factory()->create();
        Guru::factory()->create([
            'nip' => '198712342020012001',
            'id_mapel' => $mapel->id_mapel,
        ]);

        $this->actingAs(User::factory()->create())
            ->from(route('data_guru.create'))
            ->post(route('data_guru.store'), [
                'nama_guru' => 'Guru Baru',
                'nip' => '198712342020012001',
                'id_mapel' => $mapel->id_mapel,
            ])
            ->assertRedirect(route('data_guru.create'))
            ->assertSessionHasErrors('nip');

        $this->assertDatabaseCount('tbl_guru', 1);
    }

    public function test_authenticated_user_can_edit_and_update_a_guru_record(): void
    {
        $mapel = Mapel::factory()->create(['nama_mapel' => 'Matematika']);
        $guru = Guru::factory()->create([
            'nama_guru' => 'Dewi Puspita',
            'nip' => '198712342020012001',
            'id_mapel' => $mapel->id_mapel,
        ]);
        Storage::fake('public');
        $oldPhotoPath = 'guru/old-photo.png';
        Storage::disk('public')->put($oldPhotoPath, 'old photo');
        $guru->update(['foto' => $oldPhotoPath]);

        $this->actingAs(User::factory()->create())
            ->get(route('data_guru.edit', $guru))
            ->assertOk()
            ->assertSee('Edit data guru')
            ->assertSee('value="Dewi Puspita"', false);

        $this->put(route('data_guru.update', $guru), [
            'nama_guru' => 'Dewi Puspita, S.Pd.',
            'nip' => '198712342020012001',
            'mapel' => 'Informatika',
            'foto' => UploadedFile::fake()->image('dewi-baru.png'),
        ])
            ->assertRedirect(route('data_guru'))
            ->assertSessionHas('success', 'Data guru berhasil diperbarui.');

        $guru->refresh();
        $this->assertDatabaseHas('tbl_guru', [
            'id_guru' => $guru->id_guru,
            'nama_guru' => 'Dewi Puspita, S.Pd.',
            'nip' => '198712342020012001',
            'id_mapel' => $guru->id_mapel,
        ]);
        $this->assertSame('Informatika', $guru->mapel->nama_mapel);
        Storage::disk('public')->assertExists($guru->foto);
        Storage::disk('public')->assertMissing($oldPhotoPath);
    }

    public function test_guru_cannot_be_created_without_a_subject_name(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->from(route('data_guru.create'))
            ->post(route('data_guru.store'), [
                'nama_guru' => 'Dewi Puspita',
                'nip' => '198712342020012001',
                'mapel' => '',
                'foto' => UploadedFile::fake()->image('dewi.png'),
            ])
            ->assertRedirect(route('data_guru.create'))
            ->assertSessionHasErrors('mapel');

        $this->assertDatabaseCount('tbl_guru', 0);
    }

    public function test_authenticated_user_can_delete_a_guru_and_its_photo_without_deleting_its_subject(): void
    {
        Storage::fake('public');
        $mapel = Mapel::factory()->create(['nama_mapel' => 'Matematika']);
        $photoPath = 'guru/dewi.png';
        Storage::disk('public')->put($photoPath, 'photo content');
        $guru = Guru::factory()->create([
            'nama_guru' => 'Dewi Puspita',
            'id_mapel' => $mapel->id_mapel,
            'foto' => $photoPath,
        ]);

        $this->actingAs(User::factory()->create())
            ->from(route('data_guru.edit', $guru))
            ->delete(route('data_guru.destroy', $guru))
            ->assertRedirect(route('data_guru'))
            ->assertSessionHas('success', 'Data guru berhasil dihapus.');

        $this->assertDatabaseMissing('tbl_guru', ['id_guru' => $guru->id_guru]);
        $this->assertDatabaseHas('tbl_mapel', [
            'id_mapel' => $mapel->id_mapel,
            'nama_mapel' => 'Matematika',
        ]);
        Storage::disk('public')->assertMissing($photoPath);
    }

    public function test_unauthenticated_user_cannot_delete_a_guru(): void
    {
        $mapel = Mapel::factory()->create();
        $guru = Guru::factory()->create(['id_mapel' => $mapel->id_mapel]);

        $this->delete(route('data_guru.destroy', $guru))
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('tbl_guru', ['id_guru' => $guru->id_guru]);
    }

    public function test_non_image_upload_is_rejected_without_saving_guru_or_subject(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->from(route('data_guru.create'))
            ->post(route('data_guru.store'), [
                'nama_guru' => 'Dewi Puspita',
                'nip' => '198712342020012001',
                'mapel' => 'Matematika',
                'foto' => UploadedFile::fake()->create('not-an-image.txt', 10, 'text/plain'),
            ])
            ->assertRedirect(route('data_guru.create'))
            ->assertSessionHasErrors('foto');

        $this->assertDatabaseCount('tbl_guru', 0);
        $this->assertDatabaseCount('tbl_mapel', 0);
    }

    public function test_unauthenticated_user_is_redirected_from_guru_management(): void
    {
        $this->get(route('data_guru.create'))
            ->assertRedirect(route('login'));
    }
}
