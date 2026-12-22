<?php

namespace Tests\Feature;

use App\Models\Permintaan;
use App\Models\Ruang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaketATest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function akun(string $nama): User
    {
        return User::where('name', $nama)->firstOrFail();
    }

    private function rs(string $kode): Permintaan
    {
        return Permintaan::where('kode', $kode)->firstOrFail();
    }

    public function test_1_pemohon_membuat_permintaan_dengan_user_dan_status_dari_server(): void
    {
        $ruang = Ruang::where('kode', 'RG02')->first();

        $this->actingAs($this->akun('pemohon_1'))->post('/permintaan', [
            'ruang_id' => $ruang->id, 'catatan' => 'Rapat kelompok riset',
            'user_id' => $this->akun('pemohon_2')->id, 'status' => 'disetujui',
        ])->assertRedirect('/permintaan');

        $this->assertDatabaseHas('permintaans', [
            'kode' => 'RS03', 'user_id' => $this->akun('pemohon_1')->id,
            'ruang_id' => $ruang->id, 'status' => 'menunggu',
        ]);
        $this->get('/permintaan')->assertSee('RS01')->assertSee('RS03')->assertDontSee('RS02');
    }

    public function test_2_admin_melihat_semua_lalu_menyetujui_dan_menolak(): void
    {
        $this->actingAs($this->akun('admin'))->get('/permintaan')->assertSee('RS01')->assertSee('RS02');

        foreach (['RS01' => 'disetujui', 'RS02' => 'ditolak'] as $kode => $status) {
            $this->patch('/permintaan/'.$this->rs($kode)->id.'/putusan', [
                'status' => $status, 'catatan_admin' => "Catatan $kode",
            ])->assertRedirect('/permintaan');
            $this->assertSame($status, $this->rs($kode)->status);
        }

        $this->actingAs($this->akun('pemohon_1'))->get('/permintaan')
            ->assertSee('Catatan RS01')->assertDontSee('Catatan RS02');
    }

    public function test_3_detail_milik_orang_lain_ditolak(): void
    {
        $this->actingAs($this->akun('pemohon_1'))
            ->get('/permintaan/'.$this->rs('RS02')->id)->assertForbidden();
    }

    public function test_4_pemohon_tidak_bisa_memutuskan(): void
    {
        $this->actingAs($this->akun('pemohon_1'))
            ->patch('/permintaan/'.$this->rs('RS01')->id.'/putusan', ['status' => 'disetujui', 'catatan_admin' => 'x'])
            ->assertForbidden();
        $this->assertSame('menunggu', $this->rs('RS01')->status);
    }

    public function test_5_input_tidak_valid_ditolak(): void
    {
        $this->actingAs($this->akun('pemohon_1'));
        $ruang = $this->rs('RS01')->ruang_id;

        $this->post('/permintaan', ['ruang_id' => 999, 'catatan' => 'x'])->assertSessionHasErrors('ruang_id');
        $this->post('/permintaan', ['ruang_id' => $ruang, 'catatan' => ''])->assertSessionHasErrors('catatan');
        $this->post('/permintaan', ['ruang_id' => $ruang, 'catatan' => str_repeat('a', 201)])->assertSessionHasErrors('catatan');
        $this->assertDatabaseCount('permintaans', 2);

        $this->actingAs($this->akun('admin'))
            ->patch('/permintaan/'.$this->rs('RS01')->id.'/putusan', ['status' => 'disetujui', 'catatan_admin' => ''])
            ->assertSessionHasErrors('catatan_admin');
        $this->assertSame('menunggu', $this->rs('RS01')->status);
    }

    public function test_6_pembatalan_terbatas_dan_putusan_final_tidak_berubah(): void
    {
        $this->actingAs($this->akun('pemohon_1'));
        $this->post('/permintaan', ['ruang_id' => $this->rs('RS02')->ruang_id, 'catatan' => 'Batal']);
        $this->delete('/permintaan/'.$this->rs('RS02')->id)->assertForbidden();
        $this->delete('/permintaan/'.$this->rs('RS03')->id)->assertRedirect('/permintaan');
        $this->assertDatabaseMissing('permintaans', ['kode' => 'RS03']);

        $url = '/permintaan/'.$this->rs('RS01')->id;
        $this->actingAs($this->akun('admin'));
        $this->patch($url.'/putusan', ['status' => 'disetujui', 'catatan_admin' => 'Ya']);
        $this->patch($url.'/putusan', ['status' => 'ditolak', 'catatan_admin' => 'Ubah'])->assertStatus(409);
        $this->actingAs($this->akun('pemohon_1'))->delete($url)->assertStatus(409);
        $this->assertSame('disetujui', $this->rs('RS01')->status);
    }

    public function test_catatan_html_tampil_sebagai_teks_dan_tamu_dialihkan(): void
    {
        $this->get('/permintaan')->assertRedirect('/login');
        $rs = $this->rs('RS01');
        $rs->update(['catatan' => '<script>alert(1)</script>']);

        $this->actingAs($this->akun('pemohon_1'))->get('/permintaan/'.$rs->id)
            ->assertDontSee('<script>', false)->assertSee('&lt;script&gt;', false);
    }
}
