<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\Category;
use App\Models\Donation;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CampaignAndEventIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_created_campaign_and_event_appear_on_public_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $category = Category::create([
            'name' => 'Pendidikan',
            'slug' => 'pendidikan',
            'status' => 'active',
        ]);

        $campaignRes = $this->actingAs($admin)->post(route('admin.campaigns.store'), [
            'title' => 'Beasiswa Anak Yatim',
            'category_id' => $category->id,
            'target_amount' => 5000000,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addMonth()->toDateString(),
            'short_description' => 'Bantuan pendidikan anak yatim.',
            'description' => 'Program beasiswa sekolah untuk anak yatim.',
            'status' => 'active',
        ]);
        $campaignRes->assertRedirect(route('admin.campaigns'));

        $campaign = Campaign::where('title', 'Beasiswa Anak Yatim')->firstOrFail();

        $this->get(route('causes.index'))
            ->assertOk()
            ->assertSee('Beasiswa Anak Yatim');

        $this->get(route('causes.slug', $campaign->slug))
            ->assertOk()
            ->assertSee('Beasiswa Anak Yatim');

        $this->actingAs($admin)->get(route('donate'))
            ->assertOk()
            ->assertSee('Beasiswa Anak Yatim');

        $eventRes = $this->actingAs($admin)->post(route('admin.events.store'), [
            'title' => 'Bakti Sosial Nusantara',
            'location' => 'Yogyakarta',
            'event_date' => now()->addDays(10)->toDateString(),
            'target_volunteers' => 80,
            'status' => 'upcoming',
            'description' => 'Kegiatan bakti sosial bersama relawan di Yogyakarta.',
        ]);
        $eventRes->assertRedirect();

        $event = Event::where('title', 'Bakti Sosial Nusantara')->firstOrFail();

        $this->get(route('events.index'))
            ->assertOk()
            ->assertSee('Bakti Sosial Nusantara')
            ->assertSee('Yogyakarta');

        $this->get(route('events.slug', $event->slug))
            ->assertOk()
            ->assertSee('Bakti Sosial Nusantara')
            ->assertSee('80 Peserta');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Bakti Sosial Nusantara');

        Donation::create([
            'donation_code' => 'DNC-SEARCH-999',
            'midtrans_order_id' => 'DNC-SEARCH-999',
            'campaign_id' => $campaign->id,
            'donor_name' => 'Ahmad Fauzi',
            'donor_email' => 'ahmad@example.com',
            'amount' => 150000,
            'payment_method' => 'QRIS / E-Wallet',
            'receipt_number' => 'RCP-SEARCH-999',
            'status' => 'verified',
        ]);

        $this->get(route('pages.search-result', ['keyword' => 'Beasiswa']))
            ->assertOk()
            ->assertSee('Beasiswa Anak Yatim')
            ->assertSee('DNC-SEARCH-999');

        $this->get(route('pages.search-result', ['keyword' => 'DNC-SEARCH-999']))
            ->assertOk()
            ->assertSee('DNC-SEARCH-999')
            ->assertSee('Ahmad Fauzi');

        $this->actingAs($admin)->getJson(route('admin.search', ['q' => 'Beasiswa']))
            ->assertOk()
            ->assertJsonFragment(['title' => 'Beasiswa Anak Yatim']);

        $this->actingAs($admin)->getJson(route('admin.search', ['q' => 'DNC-SEARCH-999']))
            ->assertOk()
            ->assertJsonFragment(['code' => 'DNC-SEARCH-999']);
    }
}
