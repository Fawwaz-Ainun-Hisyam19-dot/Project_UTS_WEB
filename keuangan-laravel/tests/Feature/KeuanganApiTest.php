<?php

namespace Tests\Feature;

use App\Models\Dompet;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KeuanganApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_unauthenticated_api_request_returns_401_json(): void
    {
        $this->get('/api/beranda')->assertStatus(401)->assertJsonStructure(['message']);
        $this->get('/api/transaksi')->assertStatus(401);
        $this->get('/api/files')->assertStatus(401);
    }

    public function test_jwt_register_login_me_refresh_and_logout_flow(): void
    {
        // Register
        $register = $this->postJson('/api/auth/register', [
            'name' => 'Mahasiswa UMM',
            'email' => 'mahasiswa@umm.ac.id',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $register->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['data' => ['access_token', 'token_type', 'expires_in', 'user']]);

        // Login with seeded user
        $login = $this->postJson('/api/auth/login', [
            'email' => 'admin@keuangan.test',
            'password' => 'password123',
        ]);

        $login->assertStatus(200)->assertJsonPath('success', true);
        $token = $login->json('data.access_token');
        $this->assertNotEmpty($token);

        // Me
        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/auth/me')
            ->assertStatus(200)
            ->assertJsonPath('data.email', 'admin@keuangan.test');

        // Refresh
        $refresh = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/auth/refresh')
            ->assertStatus(200);
        $newToken = $refresh->json('data.access_token');
        $this->assertNotEmpty($newToken);

        // Logout
        $this->withHeader('Authorization', 'Bearer ' . $newToken)
            ->postJson('/api/auth/logout')
            ->assertStatus(200)
            ->assertJsonPath('success', true);
    }

    public function test_api_crud_and_file_upload_storage_flow(): void
    {
        Storage::fake('public');

        $user = User::where('email', 'admin@keuangan.test')->firstOrFail();
        $token = auth('api')->login($user);
        $headers = ['Authorization' => 'Bearer ' . $token];

        $kategori = Kategori::firstOrFail();
        $dompet = Dompet::firstOrFail();

        // Create transaksi with file upload
        $file = UploadedFile::fake()->image('struk-belanja.jpg', 300, 300);
        $create = $this->withHeaders($headers)->post('/api/transaksi', [
            'kategori_id' => $kategori->id,
            'dompet_id' => $dompet->id,
            'nominal' => 50000,
            'tanggal' => date('Y-m-d'),
            'keterangan' => 'Makan siang',
            'bukti_transaksi' => $file,
        ]);

        $create->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.keterangan', 'Makan siang');

        $transaksiId = $create->json('data.id');
        $buktiPath = $create->json('data.bukti_transaksi');
        $this->assertNotNull($buktiPath);
        Storage::disk('public')->assertExists($buktiPath);

        // Beranda summary
        $this->withHeaders($headers)
            ->getJson('/api/beranda')
            ->assertStatus(200)
            ->assertJsonStructure(['data' => ['bulan', 'saldo_total', 'pemasukan', 'pengeluaran', 'dompet', 'terbaru']]);

        // List files
        $this->withHeaders($headers)
            ->getJson('/api/files')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        // Upload standalone file & attach to transaksi
        $newFile = UploadedFile::fake()->create('nota.pdf', 100, 'application/pdf');
        $upload = $this->withHeaders($headers)->post('/api/files/upload', [
            'file' => $newFile,
            'transaksi_id' => $transaksiId,
        ]);
        $upload->assertStatus(201)->assertJsonPath('data.transaksi_id', $transaksiId);
        $uploadedFilename = $upload->json('data.file.filename');

        // Old file replaced, new file exists
        Storage::disk('public')->assertMissing($buktiPath);
        Storage::disk('public')->assertExists('bukti-transaksi/' . $uploadedFilename);

        // Download file
        $this->withHeaders($headers)
            ->get('/api/files/download/' . $uploadedFilename)
            ->assertStatus(200);

        // Conflict when deleting used kategori
        $this->withHeaders($headers)
            ->deleteJson('/api/kategori/' . $kategori->id)
            ->assertStatus(409);

        // Delete transaksi also deletes stored file
        $this->withHeaders($headers)
            ->deleteJson('/api/transaksi/' . $transaksiId)
            ->assertStatus(200);
        Storage::disk('public')->assertMissing('bukti-transaksi/' . $uploadedFilename);
    }

    public function test_web_routes_return_ok(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/kategori')->assertStatus(200);
        $this->get('/dompet')->assertStatus(200);
        $this->get('/transaksi')->assertStatus(200);
    }
}
