<?php

namespace Tests\Feature\Livewire\Anggota;

use App\Enums\JabatanEnum;
use App\Enums\JenisKelamin;
use App\Enums\StatusAnggotaEnum;
use App\Livewire\Anggota\Create;
use App\Models\User;
use App\Services\AnggotaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CreateTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        // bikin user admin dan login
        $this->admin = User::factory()->create([
            'email_verified_at' => now(),
            'jabatan' => JabatanEnum::Ketua, // role paling tinggi
        ]);

        $this->actingAs($this->admin);
    }

    /** @test */
    public function it_renders_the_component()
    {
        $this->get(route('anggota.create'))
            ->assertStatus(200)
            ->assertSeeLivewire('anggota.create');
    }

    /** @test */
    public function it_validates_required_fields()
    {
        Livewire::test(Create::class)
            ->set('nama', '')
            ->set('email', '')
            ->set('jabatan', '')
            ->set('status', '')
            ->call('save')
            ->assertHasErrors(['nama' => 'required', 'email' => 'required', 'jabatan' => 'required', 'status' => 'required']);
    }
    
    /** @test */
    public function it_creates_a_new_user_successfully()
    {
        $data = [
            'nama' => 'Adjis Dhani',
            'email' => 'adjis@example.com',
            'umur' => 25,
            'pekerjaan' => 'Programmer',
            'alamat' => 'Jakarta Selatan',
            'no_telepon' => '08123456789',
            'jabatan' => JabatanEnum::Ketua,
            'status' => StatusAnggotaEnum::Aktif,
            'jenis_kelamin' => JenisKelamin::LakiLaki,
        ];

        $this->mock(AnggotaService::class, function ($mock) use ($data) {
            $mock->shouldReceive('create')
                ->once()
                ->with(\Mockery::on(function ($arg) use ($data) {
                    return $arg['nama'] === $data['nama'] && $arg['email'] === $data['email'];
                }))
                ->andReturn(new User($data));
        });

        Livewire::test(Create::class)
            ->set('nama', $data['nama'])
            ->set('email', $data['email'])
            ->set('umur', $data['umur'])
            ->set('pekerjaan', $data['pekerjaan'])
            ->set('alamat', $data['alamat'])
            ->set('no_telepon', $data['no_telepon'])
            ->set('jabatan', $data['jabatan'])
            ->set('status', $data['status'])
            ->set('jenis_kelamin', $data['jenis_kelamin'])
            ->call('save')
            ->assertRedirect(route('anggota.index'));
    }

    /** @test */
    public function it_shows_error_if_email_already_exists()
    {
        User::factory()->create(['email' => 'adjis@example.com']);

        Livewire::test(Create::class)
            ->set('nama', 'Adjis')
            ->set('email', 'adjis@example.com')
            ->set('jabatan', JabatanEnum::Ketua)
            ->set('status', StatusAnggotaEnum::Aktif)
            ->call('save')
            ->assertHasErrors(['email' => 'unique']);
    }
}
