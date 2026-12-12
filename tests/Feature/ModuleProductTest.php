<?php

namespace Tests\Feature;

use App\Models\LearningMaterial;
use App\Models\MaterialOrder;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ModuleProductTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_home_page_shows_promo_modules(): void
    {
        $material = LearningMaterial::create([
            'title' => 'Bank Soal Ujian Tajwid Premium',
            'category' => 'Bank Soal & Ujian',
            'level' => 'Tahsin',
            'summary' => 'Ringkasan soal ujian',
            'content' => 'Konten soal',
            'price' => 50000,
            'promo_price' => 20000,
            'is_for_sale' => true,
            'is_free_for_santri' => true,
            'is_active' => true,
        ]);

        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Buku Panduan, Modul', false);
        $response->assertSee('Bank Soal Ujian Tajwid Premium');
        $response->assertSee('Rp 20.000');
    }

    public function test_catalog_index_shows_commercial_materials(): void
    {
        $material = LearningMaterial::create([
            'title' => 'Modul Tartil Tilawah Lengkap',
            'category' => 'Modul Panduan Santri',
            'level' => 'TPA',
            'summary' => 'Materi tartil',
            'content' => 'Isi modul',
            'price' => 30000,
            'promo_price' => 15000,
            'is_for_sale' => true,
            'is_free_for_santri' => true,
            'is_active' => true,
        ]);

        $response = $this->get(route('modul.index'));

        $response->assertStatus(200);
        $response->assertSee('Modul Tartil Tilawah Lengkap');
        $response->assertSee('Rp 15.000');
    }

    public function test_show_page_displays_details_and_order_form(): void
    {
        $material = LearningMaterial::create([
            'title' => 'Buku Tajwid Bergambar',
            'category' => 'Buku Iqro & Tajwid',
            'level' => 'Tahsin',
            'summary' => 'Buku tajwid praktis',
            'content' => 'Isi tajwid',
            'price' => 25000,
            'promo_price' => 10000,
            'is_for_sale' => true,
            'is_free_for_santri' => true,
            'is_active' => true,
        ]);

        $response = $this->get(route('modul.show', $material));

        $response->assertStatus(200);
        $response->assertSee('Buku Tajwid Bergambar');
        $response->assertSee('Beli Sekarang');
    }

    public function test_guest_cannot_download_unpaid_material(): void
    {
        Storage::disk('public')->put('learning_files/dummy.pdf', 'dummy content');

        $material = LearningMaterial::create([
            'title' => 'Modul Berbayar',
            'category' => 'Modul Panduan Santri',
            'level' => 'Tahsin',
            'summary' => 'Berbayar',
            'content' => 'Isi',
            'file_path' => 'learning_files/dummy.pdf',
            'price' => 25000,
            'is_for_sale' => true,
            'is_free_for_santri' => true,
            'is_active' => true,
        ]);

        $response = $this->get(route('modul.download', $material));

        $response->assertRedirect(route('modul.show', $material));
    }

    public function test_santri_can_download_free_material(): void
    {
        Storage::disk('public')->put('learning_files/dummy.pdf', 'dummy content');

        $user = User::factory()->create([
            'role' => 'santri',
        ]);

        Student::create([
            'user_id' => $user->id,
            'nis' => 'TEST-' . uniqid(),
            'name' => 'Santri Test',
            'level' => 'Tahsin',
            'status' => 'Aktif',
            'gender' => 'Laki-laki',
        ]);

        $material = LearningMaterial::create([
            'title' => 'Modul Khusus Santri',
            'category' => 'Modul Panduan Santri',
            'level' => 'Tahsin',
            'summary' => 'Bisa diakses santri',
            'content' => 'Isi',
            'file_path' => 'learning_files/dummy.pdf',
            'price' => 25000,
            'promo_price' => 10000,
            'is_for_sale' => true,
            'is_free_for_santri' => true,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get(route('modul.download', $material));

        $response->assertStatus(200);
        $this->assertStringContainsString('modul-khusus-santri.pdf', $response->headers->get('content-disposition'));
    }

    public function test_public_user_can_place_order(): void
    {
        $material = LearningMaterial::create([
            'title' => 'Bank Soal Semester',
            'category' => 'Bank Soal & Ujian',
            'level' => 'Tahsin',
            'summary' => 'Soal semester',
            'content' => 'Isi',
            'price' => 50000,
            'promo_price' => 20000,
            'is_for_sale' => true,
            'is_free_for_santri' => true,
            'is_active' => true,
        ]);

        $uniqueEmail = 'ahmad_' . uniqid() . '@example.com';
        $orderData = [
            'buyer_name' => 'Ahmad Fulan',
            'buyer_phone' => '081234567890',
            'buyer_email' => $uniqueEmail,
            'notes' => 'Tolong proses cepat ya',
        ];

        $response = $this->post(route('modul.order', $material), $orderData);

        $order = MaterialOrder::where('buyer_email', $uniqueEmail)->first();
        $this->assertNotNull($order);
        $this->assertEquals(20000, $order->amount);
        $this->assertEquals('pending', $order->payment_status);

        $response->assertRedirect(route('modul.order.success', $order));
    }
}
