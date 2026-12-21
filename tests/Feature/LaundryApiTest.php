<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class LaundryApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_api_requires_a_staff_token(): void
    {
        $this->getJson('/api/customers')->assertUnauthorized();
    }

    private function authenticatedUser(): User
    {
        $user = User::create([
            'name' => 'Petugas Uji',
            'username' => 'petugas-uji',
            'password' => Hash::make('kata-sandi-uji'),
        ]);

        $this->withHeader('Authorization', 'Bearer '.$user->createToken('test')->plainTextToken);

        return $user;
    }

    public function test_staff_login_issues_a_token_and_invalid_password_is_rejected(): void
    {
        User::create([
            'name' => 'Petugas Uji',
            'username' => 'petugas-uji',
            'password' => Hash::make('kata-sandi-uji'),
        ]);

        $this->postJson('/api/login', [
            'username' => 'petugas-uji',
            'password' => 'kata-sandi-uji',
        ])->assertOk()->assertJsonStructure(['token', 'user' => ['id', 'name', 'username']]);

        $this->postJson('/api/login', [
            'username' => 'petugas-uji',
            'password' => 'salah',
        ])->assertUnauthorized();
    }

    public function test_customer_phone_must_be_unique(): void
    {
        $this->authenticatedUser();

        $payload = ['name' => 'Dewi', 'phone' => '081234567890', 'address' => 'Jalan Melati'];
        $this->postJson('/api/customers', $payload)->assertCreated();
        $this->postJson('/api/customers', ['name' => 'Dewi Lain', 'phone' => $payload['phone'], 'address' => 'Alamat lain'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('phone');
    }

    public function test_work_queue_places_paid_orders_first_and_hides_finished_orders(): void
    {
        $this->authenticatedUser();
        $customer = Customer::create(['name' => 'Dewi', 'phone' => '081234567890', 'address' => 'Jalan Melati']);

        $unpaidFirst = $this->createOrder($customer, false, 'received', '2026-12-20 09:00:00');
        $paidLater = $this->createOrder($customer, true, 'washing', '2026-12-20 10:00:00');
        $this->createOrder($customer, true, 'picked_up', '2026-12-20 08:00:00');
        $this->createOrder($customer, true, 'cancelled', '2026-12-20 08:30:00');

        $this->getJson('/api/orders?queue=true')
            ->assertOk()
            ->assertJsonPath('data.data.0.id', $paidLater->id)
            ->assertJsonPath('data.data.1.id', $unpaidFirst->id)
            ->assertJsonCount(2, 'data.data');
    }

    public function test_order_price_is_calculated_by_the_server_and_updated_with_weight(): void
    {
        $this->authenticatedUser();
        $customer = Customer::create([
            'name' => 'Dewi',
            'phone' => '081234567890',
            'address' => 'Jalan Melati',
        ]);

        $response = $this->postJson('/api/orders', [
            'customer_id' => $customer->id,
            'weight' => 2.5,
            'service_type' => 'regular',
            'price_per_kg' => 1,
            'total_price' => 1,
        ])->assertCreated()
            ->assertJsonPath('data.price_per_kg', 15000)
            ->assertJsonPath('data.total_price', 37500)
            ->assertJsonPath('data.fulfillment_method', 'pickup')
            ->assertJsonPath('data.destination_address', null);

        $orderId = $response->json('data.id');
        $this->assertDatabaseHas('orders', [
            'id' => $orderId,
            'price_per_kg' => 15000,
            'total_price' => 37500,
        ]);

        $this->patchJson('/api/orders/'.$orderId, ['weight' => 4])
            ->assertOk()
            ->assertJsonPath('data.price_per_kg', 15000)
            ->assertJsonPath('data.total_price', 60000);

        $this->getJson('/api/customers/'.$customer->id.'/orders')
            ->assertOk()
            ->assertJsonPath('data.data.0.customer.name', 'Dewi')
            ->assertJsonPath('data.data.0.total_price', 60000);

        $this->postJson('/api/orders', [
            'customer_id' => $customer->id,
            'weight' => 1.234,
            'service_type' => 'regular',
        ])->assertUnprocessable()->assertJsonValidationErrors('weight');
    }

    public function test_delivery_orders_require_and_keep_a_destination_address(): void
    {
        $this->authenticatedUser();
        $customer = Customer::create([
            'name' => 'Dewi',
            'phone' => '081234567890',
            'address' => 'Jalan Melati',
        ]);
        $payload = [
            'customer_id' => $customer->id,
            'weight' => 2,
            'service_type' => 'regular',
            'fulfillment_method' => 'delivery',
        ];

        $this->postJson('/api/orders', $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('destination_address');

        $response = $this->postJson('/api/orders', array_merge($payload, [
            'destination_address' => 'Jalan Mawar No. 8',
        ]))->assertCreated()
            ->assertJsonPath('data.fulfillment_method', 'delivery')
            ->assertJsonPath('data.destination_address', 'Jalan Mawar No. 8');

        $this->patchJson('/api/orders/'.$response->json('data.id'), [
            'fulfillment_method' => 'pickup',
        ])->assertOk()
            ->assertJsonPath('data.fulfillment_method', 'pickup')
            ->assertJsonPath('data.destination_address', null);
    }

    public function test_ai_recommendation_is_returned_for_staff_review_without_saving_an_order(): void
    {
        $this->authenticatedUser();
        config([
            'services.omniroute.key' => 'test-only-key',
            'services.omniroute.model' => 'test-model',
        ]);
        Http::fake([
            '*' => Http::response([
                'choices' => [[
                    'message' => ['content' => '{"category":"stain","care_instructions":"Periksa bahan dan pisahkan sebelum dicuci."}'],
                ]],
            ]),
        ]);

        $this->postJson('/api/ai/care-suggestion', ['notes' => 'Ada noda kopi pada kemeja putih'])
            ->assertOk()
            ->assertJsonPath('requires_confirmation', true)
            ->assertJsonPath('data.category', 'stain');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_ai_placeholder_configuration_does_not_send_a_request(): void
    {
        $this->authenticatedUser();
        config([
            'services.omniroute.key' => 'ISI_API_KEY_DI_RUANG_UJIAN',
            'services.omniroute.model' => 'ISI_NAMA_MODEL_DI_RUANG_UJIAN',
        ]);
        Http::fake();

        $this->postJson('/api/ai/care-suggestion', ['notes' => 'Noda kopi pada kemeja putih'])
            ->assertServiceUnavailable();

        Http::assertNothingSent();
    }

    private function createOrder(Customer $customer, bool $paid, string $status, string $createdAt): Order
    {
        return Order::create([
            'customer_id' => $customer->id,
            'weight' => 2.5,
            'service_type' => 'regular',
            'category' => 'ordinary',
            'is_paid' => $paid,
            'status' => $status,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);
    }
}
