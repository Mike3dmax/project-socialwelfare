<?php
namespace Database\Seeders;

use App\Models\Application;
use App\Models\AssistanceDistribution;
use App\Models\User;
use Illuminate\Database\Seeder;

class DistributionSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $completedApplications = Application::whereIn('status', ['approved', 'completed'])->get();

        $distributionMethods = ['Cash', 'Bank Transfer', 'E-wallet', 'In-kind'];
        $itemsDistributed = [
            null,
            'Rice, canned goods, noodles, coffee',
            'School supplies, uniform, bag',
            'Construction materials: plywood, nails, roofing',
            'Medicine pack, first aid kit',
            'Food pack, hygiene kit, blankets',
        ];

        $count = min(180, $completedApplications->count());

        for ($i = 0; $i < $count; $i++) {
            $application = $completedApplications[$i];
            $method = $distributionMethods[array_rand($distributionMethods)];
            $amount = $application->approved_amount ?? rand(1000, 10000);

            AssistanceDistribution::create([
                'application_id' => $application->id,
                'release_date' => now()->subDays(rand(1, 60)),
                'amount' => $amount,
                'distribution_method' => $method,
                'reference_number' => 'REF-' . str_pad($i + 1, 8, '0', STR_PAD_LEFT),
                'released_by' => $admin->id,
                'receipt_number' => 'RCT-' . str_pad($i + 1, 8, '0', STR_PAD_LEFT),
                'items_distributed' => $method === 'In-kind' ? $itemsDistributed[array_rand($itemsDistributed)] : null,
                'notes' => rand(0, 1) ? 'Distribution completed successfully.' : null,
            ]);
        }
    }
}
