<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Event;
use App\Models\Vendor;
use App\Models\VendrAd;
use App\Models\Campaign;
use App\Models\Promotion;
use Illuminate\Console\Command;

class AutoApprove extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'auto:approve';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Auto approve vendor offers (after 15 mins) and events (after 15 mins)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $cutoff = Carbon::now()->subMinutes(2);

        /**
         * Auto-approve Vendor
         */

        $vendors = Vendor::where('approval', 'Pending')
            ->where('created_at', '<=', $cutoff)
            ->get();

        foreach ($vendors as $vendor) {
            $vendor->update(['approval' => 'Accepted']);
        }

        $this->info($vendors->count().' vendors auto-approved.');

        /**
         * Auto-approve Ad
         */

        $ads = VendrAd::where('approval', 'Pending')
            ->where('created_at', '<=', $cutoff)
            ->get();

        foreach ($ads as $ad) {
            $ad->update(['approval' => 'Accepted']);
        }

        $this->info($ads->count().' ads auto-approved.');

        /**
         * Auto-approve Offers
         */

        $offers = Promotion::where('approval', 'Pending')
            ->where('type', 'offer')
            ->where('created_at', '<=', $cutoff)
            ->get();

        foreach ($offers as $offer) {
            $offer->update(['approval' => 'Accepted']);
        }

        $this->info($offers->count().' offers auto-approved.');

        /**
         * Auto-approve Contests
         */

        $contests = Promotion::where('approval', 'Pending')
            ->where('type', 'contest')
            ->where('created_at', '<=', $cutoff)
            ->get();

        foreach ($contests as $contest) {
            $contest->update(['approval' => 'Accepted']);
        }

        $this->info($contests->count().' contests auto-approved.');

        /**
         * Auto-approve Events
         */

        $events = Event::where('approval', 'pending')
            ->where('created_at', '<=', $cutoff)
            ->get();

        foreach ($events as $event) {
            $event->update(['approval' => 'approved']);
        }

        $this->info($events->count().' events auto-approved.');

        /**
         * Auto-approve Campaign
         */

        $compaigns = Campaign::where('approval', 'pending')
            ->where('created_at', '<=', $cutoff)
            ->get();

        foreach ($compaigns as $compaign) {
            $compaign->update(['approval' => 'approved']);
        }

        $this->info($compaigns->count().' compaigns auto-approved.');
    }
}
