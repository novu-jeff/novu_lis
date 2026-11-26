<?php

namespace Database\Seeders;

use App\Models\MemberDocument;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeds 25 linked LIS member_documents (PDFs).
 * Link keys DUMMY-001..DUMMY-025 match CMS / DMS seeders.
 */
class DummyMediaSeeder extends Seeder
{
    public function run(): void
    {
        $manifestPath = storage_path('app/dummy_media_manifest.json');
        if (! is_file($manifestPath)) {
            $this->command?->error("Missing manifest: {$manifestPath}. Generate dummy files first.");
            return;
        }

        $manifest = json_decode(file_get_contents($manifestPath), true);
        $count = count($manifest['link_key'] ?? []);
        if ($count < 20) {
            $this->command?->error('Manifest must contain at least 20 items.');
            return;
        }

        if (MemberDocument::where('title', 'like', 'DUMMY-001%')->exists()) {
            $this->command?->info('LIS dummy documents already seeded — skipping.');
            return;
        }

        // CMS members_accounts: id => member_id
        $accounts = [
            ['member_account_id' => 1, 'member_id' => 1],
            ['member_account_id' => 2, 'member_id' => 2],
            ['member_account_id' => 4, 'member_id' => 3],
            ['member_account_id' => 3, 'member_id' => 4],
            ['member_account_id' => 5, 'member_id' => 5],
        ];
        $sessions = [2, 3, 4];
        $statuses = ['approved', 'approved', 'approved', 'forwarded', 'draft'];
        $now = Carbon::now();

        DB::transaction(function () use ($manifest, $count, $accounts, $sessions, $statuses, $now) {
            for ($i = 0; $i < $count; $i++) {
                $key = $manifest['link_key'][$i];
                $n = $i + 1;
                $account = $accounts[$i % count($accounts)];
                $status = $statuses[$i % count($statuses)];
                $sessionId = $sessions[$i % count($sessions)];

                MemberDocument::create([
                    'member_id' => $account['member_id'],
                    'member_account_id' => $account['member_account_id'],
                    'title' => "{$key} — Legislative Proposal {$n}",
                    'description' => "Cross-linked dummy doc {$key} for LIS-CMS-DMS. Pair with DMS tags and CMS gallery/album of the same key.",
                    'file_name' => basename($manifest['lis_pdf'][$i]),
                    'file_path' => $manifest['lis_pdf'][$i],
                    'status' => $status,
                    'remarks' => $status === 'approved' ? 'Seed approved for demo' : null,
                    'session_id' => in_array($status, ['approved', 'forwarded'], true) ? $sessionId : null,
                    'agenda_order' => $n,
                    'created_at' => $now->copy()->subDays($count - $i),
                    'updated_at' => $now,
                ]);
            }
        });

        $this->command?->info("Seeded {$count} LIS member documents.");
    }
}
