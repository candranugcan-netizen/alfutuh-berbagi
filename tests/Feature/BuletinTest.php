<?php

namespace Tests\Feature;

use App\Models\Buletin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BuletinTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_can_browse_and_filter_buletin_shelf(): void
    {
        Buletin::create([
            'judul' => 'Keutamaan Menuntut Ilmu Pekanan',
            'slug' => 'keutamaan-menuntut-ilmu-pekanan',
            'periode' => 'pekanan',
            'tanggal_terbit' => now()->toDateString(),
            'konten' => 'Menuntut ilmu merupakan kewajiban setiap muslim.',
            'is_published' => true,
        ]);

        Buletin::create([
            'judul' => 'Refleksi Ramadhan Bulanan',
            'slug' => 'refleksi-ramadhan-bulanan',
            'periode' => 'bulanan',
            'tanggal_terbit' => now()->toDateString(),
            'konten' => 'Ramadhan adalah bulan penuh berkah dan ampunan.',
            'is_published' => true,
        ]);

        $this->get(route('islami.buletin.index'))
            ->assertOk()
            ->assertSee('Keutamaan Menuntut Ilmu Pekanan')
            ->assertSee('Refleksi Ramadhan Bulanan');

        $this->get(route('islami.buletin.index', ['periode' => 'bulanan']))
            ->assertOk()
            ->assertSee('Refleksi Ramadhan Bulanan')
            ->assertDontSee('Keutamaan Menuntut Ilmu Pekanan');
    }

    public function test_public_can_read_buletin_and_download_pdf_directly(): void
    {
        Storage::fake('public');

        $buletin = Buletin::create([
            'judul' => 'Menjaga Amanah Harta',
            'slug' => 'menjaga-amanah-harta',
            'periode' => 'pekanan',
            'tanggal_terbit' => now()->toDateString(),
            'konten' => "## Pendahuluan\n\nAmanah adalah sifat mulia yang harus dijaga.",
            'is_published' => true,
        ]);

        $this->get(route('islami.buletin.show', $buletin->slug))
            ->assertOk()
            ->assertSee('Menjaga Amanah Harta')
            ->assertSee('Amanah adalah sifat mulia yang harus dijaga.');

        $download = $this->get(route('islami.buletin.download', $buletin->slug));
        $download->assertOk();
        $this->assertStringContainsString('attachment', (string) $download->headers->get('content-disposition'));
        $this->assertSame(1, $buletin->fresh()->downloads_count);
    }

    public function test_admin_can_create_buletin_from_template_pdf(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.buletin.template.store'), [
                'judul' => 'Adab Bermajelis Ilmu',
                'edisi' => 'Edisi #01',
                'periode' => 'pekanan',
                'tanggal_terbit' => now()->toDateString(),
                'penulis' => 'Tim Redaksi',
                'konten' => "## Adab Pertama\n\nMeluruskan niat hanya karena Allah Ta'ala.\n\n> Barangsiapa menempuh jalan untuk mencari ilmu, Allah mudahkan baginya jalan menuju surga.",
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.buletin.index', ['tab' => 'daftar']));

        $buletin = Buletin::where('judul', 'Adab Bermajelis Ilmu')->firstOrFail();
        $this->assertSame('template', $buletin->sumber);
        $this->assertNotNull($buletin->file_pdf);
        Storage::disk('public')->assertExists($buletin->file_pdf);
    }
}
