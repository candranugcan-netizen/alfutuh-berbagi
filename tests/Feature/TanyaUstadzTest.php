<?php

namespace Tests\Feature;

use App\Models\TanyaUstadzCategory;
use App\Models\TanyaUstadzQuestion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TanyaUstadzTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_public_tanya_ustadz_and_answered_questions_only(): void
    {
        $asker = User::factory()->create(['name' => 'Rahasia Penanya']);
        $category = TanyaUstadzCategory::where('slug', 'fiqih-ibadah')->firstOrFail();

        $published = TanyaUstadzQuestion::create([
            'user_id' => $asker->id,
            'category_id' => $category->id,
            'slug' => 'hukum-shalat-tahajud-sebelum-tidur',
            'judul' => 'Hukum shalat tahajud sebelum tidur malam',
            'pertanyaan' => 'Apakah shalat tahajud boleh dilakukan sebelum tidur malam?',
            'jawaban' => 'Shalat malam yang dilakukan sebelum tidur termasuk qiyamul lail.',
            'ustadz_penjawab' => 'Ustadz Ahmad',
            'status' => TanyaUstadzQuestion::STATUS_ANSWERED,
            'is_published' => true,
            'answered_at' => now(),
        ]);

        $pending = TanyaUstadzQuestion::create([
            'user_id' => $asker->id,
            'category_id' => $category->id,
            'slug' => 'pertanyaan-masih-pending',
            'judul' => 'Pertanyaan yang masih pending kurasi',
            'pertanyaan' => 'Ini belum dikurasi oleh admin sehingga tidak boleh tampil publik.',
            'status' => TanyaUstadzQuestion::STATUS_PENDING,
            'is_published' => false,
        ]);

        $response = $this->get(route('islami.tanya-ustadz.index'));
        $response->assertOk();
        $response->assertSee($published->judul);
        $response->assertSee('Anonim');
        $response->assertDontSee($pending->judul);
        $response->assertDontSee('Rahasia Penanya');

        $detailResponse = $this->get(route('islami.tanya-ustadz.show', $published->slug));
        $detailResponse->assertOk();
        $detailResponse->assertSee($published->jawaban);
        $detailResponse->assertDontSee('Rahasia Penanya');

        $this->get(route('islami.tanya-ustadz.show', $pending->slug))->assertNotFound();
    }

    public function test_guest_is_prompted_to_register_and_cannot_post_question(): void
    {
        $category = TanyaUstadzCategory::firstOrFail();

        $this->get(route('islami.tanya-ustadz.create'))
            ->assertOk()
            ->assertSee('Masuk atau Daftar Terlebih Dahulu');

        $this->post(route('islami.tanya-ustadz.store'), [
            'category_id' => $category->id,
            'judul' => 'Judul pertanyaan tamu',
            'pertanyaan' => 'Apakah tamu bisa mengirim pertanyaan tanpa mendaftar akun terlebih dahulu?',
        ])->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_submit_question_for_admin_curation(): void
    {
        $user = User::factory()->create();
        $category = TanyaUstadzCategory::firstOrFail();

        $this->actingAs($user)
            ->post(route('islami.tanya-ustadz.store'), [
                'category_id' => $category->id,
                'judul' => 'Hukum puasa sunnah hari Senin',
                'pertanyaan' => 'Bagaimana tata cara niat puasa sunnah hari Senin yang benar menurut sunnah?',
            ])
            ->assertRedirect(route('islami.tanya-ustadz.my-questions'));

        $this->assertDatabaseHas('tanya_ustadz_questions', [
            'user_id' => $user->id,
            'judul' => 'Hukum puasa sunnah hari Senin',
            'status' => TanyaUstadzQuestion::STATUS_PENDING,
            'is_published' => false,
        ]);
    }

    public function test_admin_can_curate_and_answer_question_to_publish(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $asker = User::factory()->create();
        $category = TanyaUstadzCategory::firstOrFail();

        $question = TanyaUstadzQuestion::create([
            'user_id' => $asker->id,
            'category_id' => $category->id,
            'slug' => 'tata-cara-tayammum-di-perjalanan',
            'judul' => 'Tata cara tayammum di perjalanan',
            'pertanyaan' => 'Bagaimana tata cara tayammum ketika sedang dalam perjalanan jauh?',
            'status' => TanyaUstadzQuestion::STATUS_PENDING,
            'is_published' => false,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.tanya-ustadz.update', $question->id), [
                'category_id' => $category->id,
                'judul' => $question->judul,
                'pertanyaan' => $question->pertanyaan,
                'status' => TanyaUstadzQuestion::STATUS_ANSWERED,
                'ustadz_penjawab' => 'Ustadz Budi',
                'jawaban' => 'Tayammum dilakukan dengan menepukkan kedua telapak tangan ke debu yang suci.',
                'is_published' => '1',
            ])
            ->assertRedirect();

        $question->refresh();
        $this->assertSame(TanyaUstadzQuestion::STATUS_ANSWERED, $question->status);
        $this->assertTrue($question->is_published);
        $this->assertNotNull($question->answered_at);
    }

    public function test_similarity_endpoint_recommends_matching_answered_questions(): void
    {
        $category = TanyaUstadzCategory::where('slug', 'muamalah')->firstOrFail();

        TanyaUstadzQuestion::create([
            'category_id' => $category->id,
            'slug' => 'hukum-jual-beli-online-dropship',
            'judul' => 'Hukum jual beli online sistem dropship',
            'pertanyaan' => 'Bagaimana hukum melakukan jual beli online dengan sistem dropship?',
            'jawaban' => 'Dropship diperbolehkan apabila memenuhi syarat akad salam atau wakalah.',
            'ustadz_penjawab' => 'Ustadz Hasan',
            'status' => TanyaUstadzQuestion::STATUS_ANSWERED,
            'is_published' => true,
            'answered_at' => now(),
        ]);

        $res = $this->getJson(route('islami.tanya-ustadz.similar', [
            'judul' => 'jual beli online dropship',
            'category_id' => $category->id,
        ]));

        $res->assertOk()
            ->assertJsonFragment(['judul' => 'Hukum jual beli online sistem dropship']);
    }

    public function test_search_and_category_filter_work_on_public_index(): void
    {
        $fiqih = TanyaUstadzCategory::where('slug', 'fiqih-ibadah')->firstOrFail();
        $aqidah = TanyaUstadzCategory::where('slug', 'aqidah')->firstOrFail();

        TanyaUstadzQuestion::create([
            'category_id' => $fiqih->id,
            'slug' => 'zakat-fitrah-beras',
            'judul' => 'Takaran zakat fitrah dengan beras',
            'pertanyaan' => 'Berapa kilogram takaran zakat fitrah untuk setiap jiwa?',
            'jawaban' => 'Umumnya 2,5 kg hingga 3 kg beras per jiwa.',
            'status' => TanyaUstadzQuestion::STATUS_ANSWERED,
            'is_published' => true,
            'answered_at' => now(),
        ]);

        TanyaUstadzQuestion::create([
            'category_id' => $aqidah->id,
            'slug' => 'makna-tawakal-sejati',
            'judul' => 'Makna tawakal dalam kehidupan',
            'pertanyaan' => 'Apa makna tawakal yang benar sesuai sunnah?',
            'jawaban' => 'Tawakal berarti bersandar kepada Allah setelah berikhtiar.',
            'status' => TanyaUstadzQuestion::STATUS_ANSWERED,
            'is_published' => true,
            'answered_at' => now(),
        ]);

        $this->get(route('islami.tanya-ustadz.index', ['kategori' => 'fiqih-ibadah']))
            ->assertOk()
            ->assertSee('Takaran zakat fitrah dengan beras')
            ->assertDontSee('Makna tawakal dalam kehidupan');

        $this->get(route('islami.tanya-ustadz.index', ['q' => 'tawakal']))
            ->assertOk()
            ->assertSee('Makna tawakal dalam kehidupan')
            ->assertDontSee('Takaran zakat fitrah dengan beras');
    }
}
