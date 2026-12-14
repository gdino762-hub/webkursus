<?php

namespace Tests\Feature;

use App\Models\Testimoni;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class OwnershipSementaraTest extends TestCase
{
    use DatabaseTransactions;

    public function test_pengunjung_lain_tidak_bisa_edit_dan_hapus(): void
    {
        $this->post('/testimoni', ['nama' => 'Pemilik', 'isi' => 'Bagus', 'rating' => 5])
            ->assertRedirect('/testimoni');

        $id = Testimoni::query()->max('id');

        $this->assertContains($id, $this->app['session']->get('testimoni_saya', []));

        $this->withSession(['testimoni_saya' => [$id]])
            ->put("/testimoni/{$id}", ['nama' => 'Pemilik', 'isi' => 'Diubah', 'rating' => 4])
            ->assertRedirect('/testimoni');

        $this->flushSession()->put("/testimoni/{$id}", ['nama' => 'Usil', 'isi' => 'Usil', 'rating' => 1])
            ->assertForbidden();

        $this->flushSession()->delete("/testimoni/{$id}")->assertForbidden();

        $this->flushSession()->get("/testimoni?edit={$id}")
            ->assertDontSee('Edit Testimoni');

        $this->flushSession()->get('/testimoni')
            ->assertDontSee("testimoni.hapus/{$id}");

        $this->assertDatabaseCount('ru', 1);
        $this->assertDatabaseHas('ru', ['id' => $id, 'isi' => 'Diubah']);
    }
}
