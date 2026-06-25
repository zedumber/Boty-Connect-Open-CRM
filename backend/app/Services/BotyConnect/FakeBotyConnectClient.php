<?php

namespace App\Services\BotyConnect;

use App\Contracts\BotyConnect\BotyConnectClient;
use Illuminate\Support\Str;

class FakeBotyConnectClient implements BotyConnectClient
{
    public function get(string $path, array $query = []): array
    {
        return match (true) {
            $path === '/health' => [
                'success' => true,
                'data' => ['service' => 'botyconnect_api', 'version' => 'v1', 'status' => 'ok'],
            ],
            $path === '/accounts' => $this->paginated($this->accounts()),
            preg_match('#^/accounts/[^/]+/templates$#', $path) === 1 => $this->paginated($this->templates()),
            preg_match('#^/accounts/([^/]+)$#', $path, $matches) === 1 => [
                'data' => collect($this->accounts())->firstWhere('id', $matches[1]) ?? $this->accounts()[0],
            ],
            $path === '/credits/balance' => [
                'success' => true,
                'data' => [
                    'balance' => 50000,
                    'reserved_balance' => 1250,
                    'available_balance' => 48750,
                    'status' => 'active',
                    'low_balance_threshold' => 1000,
                ],
            ],
            $path === '/credits/ledger' => $this->paginated([
                [
                    'id' => 1,
                    'type' => 'purchase',
                    'amount' => 50000,
                    'balance_after' => 50000,
                    'reserved_after' => 0,
                    'description' => 'Carga inicial simulada',
                    'created_at' => now()->subDays(2)->toISOString(),
                ],
                [
                    'id' => 2,
                    'type' => 'reserve',
                    'amount' => -1250,
                    'balance_after' => 50000,
                    'reserved_after' => 1250,
                    'description' => 'Reserva de campaña simulada',
                    'created_at' => now()->subHour()->toISOString(),
                ],
            ]),
            $path === '/campaigns' => $this->paginated($this->campaigns()),
            preg_match('#^/campaigns/([^/]+)/recipients$#', $path) === 1 => $this->paginated([
                ['id' => 'rcp_demo_1', 'wa_id' => '573001112233', 'status' => 'delivered', 'attempts' => 1],
                ['id' => 'rcp_demo_2', 'wa_id' => '573004445566', 'status' => 'queued', 'attempts' => 0],
            ]),
            preg_match('#^/campaigns/([^/]+)$#', $path, $matches) === 1 => [
                'data' => collect($this->campaigns())->firstWhere('id', $matches[1]) ?? $this->campaigns()[0],
            ],
            $path === '/webhooks/endpoints' => $this->paginated([]),
            default => ['success' => true, 'data' => []],
        };
    }

    public function post(string $path, array $payload = []): array
    {
        if ($path === '/accounts/coexistence-link') {
            return [
                'success' => true,
                'data' => [
                    'onboarding_url' => 'https://business.facebook.com/fake-botyconnect-onboarding',
                    'attempt_id' => 'oba_demo_'.Str::lower(Str::random(8)),
                    'expires_at' => now()->addMinutes(30)->toISOString(),
                ],
            ];
        }

        if ($path === '/campaigns') {
            return [
                'data' => [
                    'id' => 'cmp_demo_'.Str::lower(Str::random(8)),
                    'external_reference' => $payload['external_reference'] ?? null,
                    'account_id' => $payload['account_id'],
                    'template_name' => $payload['template_name'],
                    'template_language' => $payload['language'] ?? 'es_CO',
                    'status' => 'queued',
                    'total_recipients' => count($payload['recipients']),
                    'reserved_credits' => count($payload['recipients']),
                    'consumed_credits' => 0,
                    'released_credits' => 0,
                    'queued' => count($payload['recipients']),
                    'sent' => 0,
                    'delivered' => 0,
                    'read' => 0,
                    'failed' => 0,
                    'created_at' => now()->toISOString(),
                ],
            ];
        }

        if ($path === '/messages') {
            return [
                'data' => [
                    'id' => 'msg_demo_'.Str::lower(Str::random(8)),
                    'wam_id' => null,
                    'account_id' => $payload['account_id'],
                    'to' => $payload['to'],
                    'type' => $payload['type'],
                    'status' => 'queued',
                    'external_reference' => $payload['external_reference'] ?? null,
                    'credits_reserved' => 1,
                    'created_at' => now()->toISOString(),
                ],
            ];
        }

        if ($path === '/webhooks/endpoints') {
            return [
                'success' => true,
                'data' => [
                    'id' => 'whend_demo_'.Str::lower(Str::random(8)),
                    'url' => $payload['url'],
                    'events' => $payload['events'],
                    'status' => 'active',
                    'signing_secret' => 'whsec_fake_only_for_local_development',
                    'signing_secret_preview' => 'whsec_fake...',
                ],
            ];
        }

        if (str_ends_with($path, '/cancel')) {
            return ['data' => [...$this->campaigns()[0], 'status' => 'cancelled']];
        }

        return ['success' => true, 'data' => $payload];
    }

    public function delete(string $path): array
    {
        return ['success' => true, 'data' => ['status' => 'inactive']];
    }

    private function paginated(array $data): array
    {
        return [
            'data' => $data,
            'meta' => [
                'current_page' => 1,
                'per_page' => 50,
                'total' => count($data),
                'last_page' => 1,
            ],
        ];
    }

    private function accounts(): array
    {
        return [
            [
                'id' => 'wacc_demo_sales',
                'label' => 'Ventas',
                'external_reference' => 'ventas-principal',
                'phone_number' => '+57 300 111 2233',
                'name' => 'Boty Demo',
                'status' => 'active',
                'connection_mode' => 'coexistence',
                'subscribed_to_webhooks' => true,
                'quality_rating' => 'GREEN',
                'daily_limit' => 1000,
                'messages_sent_today' => 120,
                'connected_at' => now()->subMonth()->toISOString(),
            ],
        ];
    }

    private function templates(): array
    {
        return [
            [
                'id' => 'tpl_demo_1',
                'name' => 'bienvenida_cliente',
                'display_name' => 'Bienvenida cliente',
                'language' => 'es_CO',
                'status' => 'approved',
                'category' => 'UTILITY',
                'body_text' => 'Hola {{1}}, gracias por contactar a {{2}}.',
                'header_type' => null,
                'variable_count' => 2,
            ],
            [
                'id' => 'tpl_demo_2',
                'name' => 'promocion_mensual',
                'display_name' => 'Promoción mensual',
                'language' => 'es_CO',
                'status' => 'approved',
                'category' => 'MARKETING',
                'body_text' => 'Hola {{1}}, aprovecha {{2}} de descuento.',
                'header_type' => 'image',
                'variable_count' => 2,
            ],
        ];
    }

    private function campaigns(): array
    {
        return [
            [
                'id' => 'cmp_demo_2026',
                'external_reference' => 'crm-demo-001',
                'account_id' => 'wacc_demo_sales',
                'template_name' => 'promocion_mensual',
                'template_language' => 'es_CO',
                'status' => 'processing',
                'total_recipients' => 1250,
                'reserved_credits' => 1250,
                'consumed_credits' => 860,
                'released_credits' => 0,
                'queued' => 390,
                'sent' => 860,
                'delivered' => 790,
                'read' => 620,
                'failed' => 12,
                'created_at' => now()->subHour()->toISOString(),
            ],
        ];
    }
}
