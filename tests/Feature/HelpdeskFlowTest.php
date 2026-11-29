<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HelpdeskFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_create_ticket_page(): void
    {
        $response = $this->get('/tickets/create');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_create_ticket_and_export_csv(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Jaringan Wi-Fi', 'description' => 'Gangguan internet']);

        $response = $this->actingAs($user)->post('/tickets', [
            'category_id' => $category->id,
            'title'       => 'Router Gedung M Mati Total',
            'description' => 'Koneksi internet di ruang dosen lantai 2 terputus sejak pagi.',
            'priority'    => 'high',
        ]);

        $ticket = Ticket::first();
        $this->assertNotNull($ticket);
        $response->assertRedirect('/tickets/' . $ticket->id);

        $csvResponse = $this->actingAs($user)->get('/tickets/export/csv');
        $csvResponse->assertOk();
    }

    public function test_api_v1_returns_tickets_json(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Perangkat', 'description' => 'Hardware']);
        Ticket::create([
            'user_id'     => $user->id,
            'category_id' => $category->id,
            'title'       => 'Proyektor Lab Rusak',
            'description' => 'Lampu proyektor tidak menyala saat dinyalakan.',
            'priority'    => 'medium',
            'status'      => 'open',
        ]);

        $response = $this->getJson('/api/v1/tickets');
        $response->assertOk()
            ->assertJsonFragment(['title' => 'Proyektor Lab Rusak']);
    }
}
