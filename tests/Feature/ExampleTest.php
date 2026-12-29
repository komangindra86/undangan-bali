<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        config()->set('services.custom_invitation.whatsapp_number', '6281234567890');

        $response = $this->get('/');

        $response
            ->assertStatus(200)
            ->assertSee('Undangan digital Bali, <em>', false)
            ->assertSee('Coba tanpa login')
            ->assertSee('Wedding Gift')
            ->assertSee('Biaya platform 1% dipotong dari nominal yang diajukan saat pemilik undangan mencairkan saldo.')
            ->assertSee('Total bayar tamu')
            ->assertSee('Rp100.000')
            ->assertSee('Rp99.000')
            ->assertDontSee('Rp102.000')
            ->assertSee('Mulai sendiri secara gratis')
            ->assertSee('Konsultasi Custom via WhatsApp')
            ->assertSee('https://wa.me/6281234567890?text=', false)
            ->assertSee('Download di Google Play')
            ->assertSee('https://play.google.com/store/apps/details?id=com.balisantih.undanganbali', false);
    }

    public function test_privacy_policy_page_is_available(): void
    {
        $this->get('/privacy-policy')
            ->assertOk()
            ->assertSee('Kebijakan Privasi Undangan Bali Santih')
            ->assertSee('Kunci Midtrans dan iPaymu hanya disimpan di backend Laravel')
            ->assertSee('iPaymu, Xendit, atau Midtrans untuk memproses gift')
            ->assertSee('Aplikasi mobile tidak menyediakan checkout')
            ->assertSee('usia opsional')
            ->assertSee('tidak otomatis masuk feed')
            ->assertSee('orang tua atau wali')
            ->assertSee('Xendit')
            ->assertSee('Firebase Cloud Messaging')
            ->assertSee('Login Google')
            ->assertSee('id="penghapusan-akun"', false)
            ->assertSee('Buka Halaman Hapus Akun')
            ->assertSee('pilih <strong>Hapus Akun</strong>', false)
            ->assertSee('admin.balisantih@gmail.com')
            ->assertSee('Saldo tanda kasih yang belum dicairkan hangus')
            ->assertDontSee('atau notifikasi push untuk MVP ini');
    }

    public function test_terms_of_service_page_is_available(): void
    {
        $this->get('/terms-of-service')
            ->assertOk()
            ->assertSee('Syarat dan Ketentuan Undangan Bali Santih')
            ->assertSee('Konten Pengguna')
            ->assertSee('Musik Bawaan')
            ->assertSee('katalog Pixabay')
            ->assertSee('Ketentuan Penggunaan Audio dan Musik Latar')
            ->assertSee('tidak boleh mengunduh, menjual, mendaftarkan ke Content ID')
            ->assertSee('Gift dan Pembayaran')
            ->assertSee('Biaya platform 1% dipotong dari nominal yang diajukan')
            ->assertDontSee('Nominal gift, biaya layanan, dan total pembayaran');
    }

    public function test_audio_copyright_terms_page_is_available(): void
    {
        $this->get('/audio-copyright-terms')
            ->assertOk()
            ->assertSee('KETENTUAN PENGGUNAAN AUDIO DAN MUSIK LATAR')
            ->assertSee('Fasilitas Musik Bawaan')
            ->assertSee('Fitur Unggah Mandiri')
            ->assertSee('Pernyataan Jaminan Pengguna')
            ->assertSee('Pelepasan Tuntutan Hukum')
            ->assertSee('Kebijakan Penurunan Konten')
            ->assertSee('Risiko Pembatasan Media Sosial Pihak Ketiga')
            ->assertSee('Pixabay Content License');
    }
}
