<?php

namespace App\Livewire\UserDashboard\Promos;

use App\Models\AppliedPromoCode;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class UsageHistory extends Component
{
    public $promo_used_count, $average_savings, $total_savings;

    public function calculate()
    {
        // TODO:: MUST BE CACHED
        $user_id = Auth::user()->id;
        $transactions_query = Transaction::where([
            'transactor_id' => $user_id,
            'status' => 'active',
            'service_type' => 'offer_booking'
        ]);

        $this->promo_used_count = $transactions_query->count();

        if ($this->promo_used_count > 0) {
            foreach ($transactions_query->get() as $transaction) {

                $invoice = json_decode($transaction->invoice);
                $discounts = collect($invoice->items)->filter(fn($item) => ($item->is_discount ?? false) == true);
                $amounts = [];

                foreach ($discounts as $discount) {
                    $amounts[] = $discount->amount;
                }

                $this->total_savings += array_sum($amounts);
            }

            $this->average_savings = $this->total_savings / $this->promo_used_count;
        }
    }

    public function mount()
    {
        $this->calculate();
    }

    public function render()
    {
        $user_id = Auth::user()->id;
        $transactions = Transaction::where([
            'transactor_id' => $user_id,
            'status' => 'active',
            'service_type' => 'offer_booking'
        ])->has('applied_promo')->paginate(10);

        // $applied_promo_codes_query = AppliedPromoCode::whereHas('transaction', function ($query) {
        //     $user_id = Auth::user()->id;
        //     $query->where('transactor_id', $user_id);
        // });
        // $applied_promo_codes = $applied_promo_codes_query->with(['transaction', 'promo'])->paginate(10);


        return view('livewire.user-dashboard.promos.usage-history', [
            "transactions" => $transactions
        ]);
    }
}
