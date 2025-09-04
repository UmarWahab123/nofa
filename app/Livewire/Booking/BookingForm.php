<?php

namespace App\Livewire\Booking;

use App\Models\ApplicableAddOn;
use App\Models\ApplicablePromoCode;
use App\Models\AppliedAddOn;
use App\Models\AppliedPromoCode;
use App\Models\Booking;
use App\Models\ContactInformation;
use App\Models\DateTimeStatus;
use App\Models\Offer;
use App\Models\OrderedItem;
use App\Models\PromoCode;
use App\Models\Setting;
use App\Models\Transaction;
use App\Services\DateTimeExtensions;
use App\Services\StringUtils;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Illuminate\Support\Str;

class BookingForm extends Component
{
    public $current_step = "date_time"; // date_time, ticket, checkout
    public $offer,
        $add_ons,
        $per_person_add_ons, // per_person add ons
        $per_booking_add_ons; // per_booking add ons

    public $attendants = [], $active_attendant_index, $flat_rate_addons = [];
    public $start_date = null, $end_date = null, $time_selected = null;

    public $invoice_items = [];
    public $promo_code, $default_promo_code, $applied_promo_codes = [];

    public $booked_times_count = [];
    public $blocked_times = [];

    public $calendar_key = "";

    public $full_name, $phone_number, $email_address, $nationality, $id_number;

    protected $listeners = ['dateSelected' => 'select_calendar_date'];

    public function set_active_attendant_index($index)
    {
        $this->active_attendant_index = $index;
    }

    public function select_add_on($add_on_id)
    {
        $add_on = $this->get_add_on_info($add_on_id);


        if ($add_on->charged_per == "per_person") {
            $add_ons = $this->attendants[$this->active_attendant_index]['add_ons'] ?? [];
            $key = array_search($add_on_id, $add_ons);

            if ($key !== false) {
                unset($add_ons[$key]);
            } else {
                $add_ons[] = $add_on_id;
            }

            $this->attendants[$this->active_attendant_index]['add_ons']
                = array_values($add_ons);
        }

        if ($add_on->charged_per == "per_booking") {
            $key = array_search($add_on_id, $this->flat_rate_addons);
            if ($key !== false) {
                unset($this->flat_rate_addons[$key]);
            } else {
                $this->flat_rate_addons[] = $add_on_id;
            }
        }
    }

    public function go_back()
    {
        if ($this->current_step == "checkout") {
            $this->current_step = "ticket";
            return;
        }

        if ($this->current_step == "ticket") {
            $this->current_step = "date_time";
            return;
        }
    }

    public function pre_fill_contact_information()
    {
        $previous_contact = ContactInformation::where('user_id', Auth::user()->id)->latest()->first();

        $this->full_name = $previous_contact->full_name ?? Auth::user()->name;
        $this->phone_number = $previous_contact->phone_number ?? "";
        $this->email_address = $previous_contact->email_address ?? Auth::user()->email;
        $this->nationality = $previous_contact->nationality ?? "";
        $this->id_number = $previous_contact->id_number ?? "";
    }

    public function validate_payload($step)
    {
        if ($step == "date_time") {

            $validation = [
                "start_date" => "required",
            ];

            if (!empty($this->offer->time_options->toArray())) {
                $validation["time_selected"] = "required";
            }

            if ($this->offer->booking_config == "ranged_date_check_in_out") {
                $validation["end_date"] = "required";
            }
            $this->validate($validation);
        }

        if ($step == "ticket") {
            $this->validate([
                "attendants" => "required|array|min:" . ($this->offer->minimum_ticket_count ?? 1),
            ]);

            $this->pre_fill_contact_information();
        }

        if ($this->current_step == "checkout") {
            $this->validate([
                "full_name" => "required",
                "phone_number" => "required",
                "email_address" => "required|email",
            ]);
        }
    }

    public function next_step()
    {
        $this->resetErrorBag();
        if ($this->current_step == "date_time") {
            $this->validate_payload("date_time");
            $this->current_step = "ticket";
        } else if ($this->current_step == "ticket") {
            $this->validate_payload("ticket");
            $this->generate_invoice_items();

            if (!empty($this->default_promo_code)) {
                $this->promo_code = $this->default_promo_code;
                $this->apply_promo_code();
            }

            $this->current_step = "checkout";
            return;
        }

        if ($this->current_step == "checkout") {
            $this->validate_payload("checkout");
            $this->proceed_to_payment();
        }
    }

    public function proceed_to_payment()
    {
        $booking = Booking::create([
            "user_id" => Auth::user()->id,
            "status" => "active",
            "booked_on" => $this->start_date,
            "end_date" => $this->end_date,
            "time_id" => $this->time_selected
        ]);

        ContactInformation::create([
            "full_name" => $this->full_name,
            "phone_number" => $this->phone_number,
            "email_address" => $this->email_address,
            "nationality" => $this->nationality,
            "id_number"  => $this->id_number,
            "booking_id" => $booking->id,
            "user_id" => Auth::user()->id
        ]);

        foreach ($this->attendants as $attendant) {
            $ordered_item = OrderedItem::create([
                "booking_id" => $booking->id,
                "offer_id" => $this->offer->id,
                "area_id" => $this->offer->area_id,
                "full_name" => $attendant['full_name'],
                "price_atm" => $this->offer->price
            ]);

            if (!empty($attendant['add_ons'])) {
                foreach ($attendant['add_ons'] as $add_on_id) {
                    AppliedAddOn::create([
                        "ordered_item_id" => $ordered_item->id,
                        "add_on_id" => $add_on_id
                    ]);
                }
            }
        }


        $hold_until = Carbon::now()->addHour();

        if (!empty($this->time_selected)) {
            DateTimeStatus::create([
                "offer_id" => $this->offer->id,
                "date" => $this->start_date,
                "time_option_id" => $this->time_selected,
                "booking_id" => $booking->id,
                "status" => "booked",
                "mode" => "once",
                "hold_until" => $hold_until
            ]);
        }

        if (!empty($this->start_date) && !empty($this->end_date)) {
            $date_range = DateTimeExtensions::get_range_dates($this->start_date, $this->end_date);

            foreach ($date_range as $index => $date) {
                $status = "booked";

                if ($index == 0) {
                    $status = "booked_check_in";
                }

                if ($index == (count($date_range) - 1)) {
                    $status = "booked_check_out";
                }

                DateTimeStatus::create([
                    "offer_id" => $this->offer->id,
                    "booking_id" => $booking->id,
                    "date" => $date,
                    "status" => $status,
                    "mode" => "once",
                    "hold_until" => $hold_until
                ]);
            }
        }

        if (!empty($this->applied_promo_codes)) {
            foreach ($this->applied_promo_codes as $applied_promo_code) {
                AppliedPromoCode::create([
                    "booking_id" => $booking->id,
                    "promo_code_id" => $applied_promo_code->id,
                ]);
            }
        }

        $order_reference = $booking->id . "-" . Str::random(8) . "-OB";

        Transaction::create([
            "resource_id" => $booking->id,
            "service_type" => "offer_booking",
            "amount" => $this->invoice_items['total'],
            "amount_before_vat" => $this->invoice_items['sub_total'],
            "transactor_id" => Auth::user()->id,
            "invoice" => json_encode($this->invoice_items),
            "payment_gateway" => "none",
            "order_reference_id" => $order_reference
        ]);

        return redirect()->route('mockPayment', [
            'order_reference_id' => $order_reference,
            'locale' => app()->getLocale()
        ]);
    }

    public function get_add_on_info($add_on_id)
    {
        $found_add_on = null;

        foreach ($this->add_ons as $add_on) {
            if ($add_on->add_on->id == $add_on_id) {
                $found_add_on = $add_on->add_on;
            }
        }

        return $found_add_on;
    }

    public function generate_invoice_items()
    {

        $this->invoice_items = [];
        $sub_total = 0;


        if ($this->offer->pricing_mode == "per_person") {
            foreach ($this->attendants as $attendant) {
                $prices = [
                    "adult" => $this->offer->price,
                    "kid" => $this->offer->price_kids,
                ];
                $actual_price = $prices[$attendant['age_group']];

                $sub_total += $actual_price;
                $add_ons = [];
                if (!empty($attendant['add_ons'])) {
                    foreach ($attendant['add_ons'] as $add_on) {
                        $add_on_data = $this->get_add_on_info($add_on);
                        $add_ons[] = [
                            "label" => $add_on_data->title,
                            "amount" => $add_on_data->price,
                        ];
                        $sub_total += $add_on_data->price;
                    }
                }

                $this->invoice_items['items'][] = [
                    "label" => $attendant['full_name'],
                    "description" => $this->offer->name,
                    "amount" => $actual_price,
                    "age_group" => $attendant['age_group'] ?? "",
                    "has_price_variation" => $attendant['has_price_variation'] ?? "",
                    "sub_items" => $add_ons,
                    "is_attendant" => true
                ];
            }
        }

        if ($this->offer->pricing_mode == "per_night") {
            $start_date = Carbon::parse($this->start_date);
            $end_date = Carbon::parse($this->end_date);
            $total_days = $start_date->diffInDays($end_date, true);
            $booked_days_price = $this->offer->price * $total_days;

            $people = [];

            foreach ($this->attendants as $attendant) {
                $add_ons = [];
                $add_on_names = "";
                $add_on_total = 0;
                if (!empty($attendant['add_ons'])) {
                    foreach ($attendant['add_ons'] as $index => $add_on) {
                        $add_on_data = $this->get_add_on_info($add_on);
                        $add_on_names = $add_on_names . ($index > 0 ? ", " : trans("generic.with") . " ") . $add_on_data->title;
                        $add_on_total += $add_on_data->price;
                        $add_ons[] = [
                            "label" => $add_on_data->title,
                            "amount" => $add_on_data->price,
                        ];
                        $sub_total += $add_on_data->price;
                    }
                }

                $people[] = [
                    "label" => $attendant['full_name'] . " " . $add_on_names,
                    "sub_items" => $add_ons,
                    "amount" => $add_on_total,
                ];
            }

            $this->invoice_items['items'][] = [
                "label" => str_replace([":day", ":offer_name"], [$total_days, $this->offer->name],  trans('landing.per_night_booking_desc')),
                "description" => $this->offer->price . trans('generic.SAR') . " " .  trans('generic.' . $this->offer->pricing_mode),
                "amount" => $booked_days_price,
                "sub_items" => $people
            ];
            $sub_total += $booked_days_price;
        }

        foreach ($this->flat_rate_addons as $add_on_id) {
            $add_on = $this->get_add_on_info($add_on_id);
            $this->invoice_items['items'][] = [
                "label" => $add_on->title,
                "amount" => $add_on->price,
            ];
            $sub_total += $add_on->price;
        }

        if (!empty($this->applied_promo_codes)) {
            foreach ($this->applied_promo_codes as $applied_promo_code) {

                // CALCULATE BY PERCENTAGE [DONE]
                if ($applied_promo_code->promo_type == "percentage") {
                    $percent = $applied_promo_code->value / 100;
                    $to_deduct = $sub_total * $percent;
                    $deducted_amount = $sub_total - $to_deduct;
                    $this->invoice_items['items'][] = [
                        "label" => trans('landing.promo_code') . " : " . $applied_promo_code->code_name . " (" . $applied_promo_code->value . "%)",
                        "amount" => $to_deduct,
                        "mode" => "deduct",
                        "is_discount" => true,
                        "promo_type" => $applied_promo_code->promo_type
                    ];
                    $sub_total = $deducted_amount;
                }

                // CALCULATE BY FIXED AMOUNT
                if ($applied_promo_code->promo_type == "fixed") {
                    $deducted_amount = $sub_total - $applied_promo_code->value;
                    $this->invoice_items['items'][] = [
                        "label" => trans('landing.promo_code') . " : " . $applied_promo_code->code_name . " (" . $applied_promo_code->value . " SAR)",
                        "amount" => $applied_promo_code->value,
                        "mode" => "deduct",
                        "is_discount" => true,
                        "promo_type" => $applied_promo_code->promo_type
                    ];
                    $sub_total = $deducted_amount;
                }

                // CALCULATE BY FIXED AMOUNT
                if ($applied_promo_code->promo_type == "group_deals") {
                    // TODO:: DETERMINE NUMBER OF DIFFERENCE
                    $firstIndex = collect($this->invoice_items['items'])
                        ->filter(fn($item) => !empty($item['is_attendant']) && $item['is_attendant'] === true)
                        ->keys()
                        ->first();
                    $attendee = $this->invoice_items['items'][$firstIndex];
                    $original_amount = $attendee["amount"];
                    $attendee["amount"] = 0;
                    $sub_total = $sub_total - $original_amount;
                    $this->invoice_items['items'][$firstIndex] = $attendee;
                    $this->invoice_items['items'][] = [
                        "label" => trans('landing.promo_code') . " : " . $applied_promo_code->code_name,
                        "amount" => $original_amount,
                        "mode" => "deduct",
                        "is_discount" => true,
                        "promo_type" => $applied_promo_code->promo_type
                    ];
                }
            }
        }

        $this->invoice_items['sub_total'] = $sub_total;

        $vat = $sub_total * .15;
        $this->invoice_items['items'][] = [
            "label" => "VAT (15%)",
            "amount" => $vat
        ];
        $this->invoice_items['total'] = $sub_total + $vat;
    }

    public function update_ticket_count($mode, $age_group = 'adult')
    {
        if ($mode === "minus" && !empty($this->attendants)) {
            foreach ($this->attendants as $index => $attendant) {
                if ($attendant["age_group"] === $age_group) {
                    array_splice($this->attendants, $index, 1);
                    break;
                }
            }
        }

        if ($mode == "plus") {
            $this->attendants[] =
                [
                    "full_name" => StringUtils::randomNames(),
                    "age_group" => $age_group,
                    "has_price_variation" => !empty($this->offer->price_kids)
                ];
        }

        $this->generate_invoice_items();
    }

    public function remove_attendant($index)
    {
        array_splice($this->attendants, $index, 1);
    }

    public function get_blocked_time_slots($selected_date)
    {
        $this->blocked_times = [];
        $available_count = $this->offer->available_count;
        $filter = [
            "offer_id" => $this->offer->id
        ];

        $time_statuses = DateTimeStatus::where($filter)
            ->whereDate('date', $selected_date)
            ->whereNotNull('time_option_id')
            ->whereNot('mode', 'hold')
            ->get();

        $time_statuses_hold = DateTimeStatus::where($filter)
            ->whereDate('date', $selected_date)
            ->whereNotNull('time_option_id')
            ->where('mode', 'hold')
            ->where('hold_until', '>', Carbon::now())
            ->get();

        $time_statuses = $time_statuses->merge($time_statuses_hold);

        foreach ($time_statuses as $time_status) {
            $booked_count = ($this->booked_times_count[$time_status->time_option_id] ?? 0);
            $this->booked_times_count[$time_status->time_option_id] = $booked_count + 1;

            if ($this->booked_times_count[$time_status->time_option_id] >= $available_count) {
                $this->blocked_times[] = $time_status->time_option_id;
            }
        }
    }

    public function select_calendar_date($params)
    {
        $date = $params['date'];
        $for = $params['for'] ?? "start_date";
        $blocked_dates = $params['blocked_dates'] ?? [];

        if ($for == "start_date") {
            $this->start_date = $date;
        }

        if (
            !empty($this->start_date) &&
            $this->offer->booking_config == "date_with_time"
        ) {
            $this->get_blocked_time_slots($this->start_date);
        }

        if ($for == "end_date") {
            $is_past = Carbon::parse($date)->isBefore(Carbon::parse($this->start_date));

            $selected_dates =  $is_past ? DateTimeExtensions::get_range_dates(
                $date,
                $this->start_date
            ) : DateTimeExtensions::get_range_dates(
                $this->start_date,
                $date
            );

            if (!empty($blocked_dates) && !empty(array_intersect($selected_dates, $blocked_dates))) {
                $this->addError('start_date', trans('landing.dates_occupied'));
            } else {

                if ($is_past) {
                    $this->start_date = $date;
                } else {
                    $this->end_date = $date;
                }
            }
        }

        $this->calendar_key = Str::random(8);
    }

    public function select_time($time_id)
    {
        if (in_array($time_id, $this->blocked_times)) {
            return;
        }

        $this->time_selected = $time_id;
    }

    public function get_filtered_addons($charged_per)
    {
        $add_ons = [];

        foreach ($this->add_ons as $add_on) {
            if ($add_on->add_on->charged_per == $charged_per) {
                $add_ons[] = $add_on;
            }
        }

        return $add_ons;
    }

    public function subscribe_news_letter()
    {
        Setting::UpdateOrCreate([
            "email" => Auth::user()->email,
            "type" => "newsletter",
            "value" => "all",
        ], [
            "email" => Auth::user()->email,
            "type" => "newsletter",
            "value" => "all",
            "status" => "active"
        ]);

        $this->dispatch('toast', [
            'title' => 'Success!',
            'text'  => 'You have successfully subscribed to our newsletter!',
            'icon'  => 'success',
            'timer' => 3000,
        ]);
    }

    public function apply_promo_code()
    {
        $this->validate([
            'promo_code' => 'required'
        ]);

        $this->resetErrorBag();
        $code_name = trim($this->promo_code);
        $promo_code = PromoCode::where('code_name', $code_name)->first();


        // VALIDATION [DONE]
        if (empty($promo_code)) {
            $this->addError('promo_code', trans('landing.promo_code_not_exist'));
            return;
        }

        // VALIDATION [DONE]
        $already_exists = !empty(current(array_filter(
            $this->applied_promo_codes,
            fn($promo) => $promo->code_name == $promo_code->code_name
        )));
        if ($already_exists) {
            $this->addError('promo_code', "You have already used this code in this booking.");
            return;
        }

        // VALIDATION [DONE]
        if (Carbon::parse($promo_code->valid_until)->toDateString() < now()->toDateString()) {
            $this->addError('promo_code', trans('landing.promo_code_expired'));
            return;
        }

        // VALIDATION [DONE]
        if ($promo_code->promo_type == "group_deals" && count($this->attendants) != $promo_code->group_deals_book_for) {
            $this->addError('promo_code', "You must book {$promo_code->group_deals_book_for} tickets to avail this promo.");
            return;
        }

        // VALIDATION [DONE]
        $universal_usage_limit = $promo_code->universal_usage_limit;
        $promo_code_uses = AppliedPromoCode::where('promo_code_id', $promo_code->id)->whereHas('booking', function ($query) {
            $query->where([
                'status' => 'active'
            ]);
        })->count();
        if (!empty($universal_usage_limit) && $promo_code_uses >= $universal_usage_limit) {
            $this->addError('promo_code', "This promo code has reached its maximum number of uses.");
            return;
        }

        // VALIDATION [DONE]
        $unstackable_promo = current(array_filter(
            $this->applied_promo_codes,
            fn($promo) => $promo->is_stackable == 0
        ));
        if (!empty($unstackable_promo)) {
            $this->addError('promo_code', "{$unstackable_promo->code_name} is not stackable with other offers or discounts.");
            return;
        }

        // VALIDATION [DONE]
        $is_not_stackable = !empty($promo_code->is_stackable) && !$promo_code->is_stackable && !empty($this->applied_promo_codes);
        if ($is_not_stackable) {
            $this->addError('promo_code', "This promo code is not stackable with other offers or discounts.");
            return;
        }

        // VALIDATION [DONE]
        $has_applied_promo = AppliedPromoCode::whereHas('booking', function ($query) {
            $user_id = Auth::user()->id;
            $query->where([
                'user_id' => $user_id,
                'status' => 'active'
            ]);
        })->where([
            'promo_code_id' => $promo_code->id
        ])->exists();
        if ($has_applied_promo) {
            $this->addError('promo_code', "Each user can only redeem a promo code once");
            return;
        }

        // VALIDATION [DONE]
        if ($promo_code->condition == "subscribed_to_newsletter") {
            $is_subscribed_newsletter = Setting::where([
                'type' => 'newsletter',
                'status' => 'active',
            ])->exists();

            if (!$is_subscribed_newsletter) {
                $this->addError(
                    'promo_code',
                    "This promo code is only available to users subscribed to our newsletter. <span class='underline text-primary! cursor-pointer' wire:click='subscribe_news_letter'>"
                        . "<span wire:loading.remove>Subscribe now!</span>"
                        .       "<span wire:loading>Loading...</span>"
                        . "</span>"
                );
                return;
            }
        }

        // VALIDATION [DONE]
        if (!empty($promo_code->minimum_booking_amount) && $promo_code->minimum_booking_amount > $this->invoice_items['sub_total']) {
            $this->addError('promo_code', "To use this promo code, your booking subtotal must be at least {$promo_code->minimum_booking_amount} SAR. Your current subtotal is {$this->invoice_items['sub_total']} SAR.");
            return;
        }

        // VALIDATION [DONE]
        $account_created = Carbon::parse(Auth::user()->created_at);
        if ($promo_code->condition == "new_accounts" && $account_created->lt(now()->subWeeks(2))) {
            $this->addError('promo_code', "This promo code is only valid for new accounts.");
            return;
        }

        // VALIDATION [DONE]
        if ($promo_code->applicable_to != "all") {
            $is_applicable = ApplicablePromoCode::where([
                "offer_id" => $this->offer->id,
                "promo_code_id" => $promo_code->id,
                "status" => "active"
            ])->exists();

            if (!$is_applicable) {
                $this->addError('promo_code', trans('landing.promo_code_not_applicable'));
                return;
            }
        }

        $this->promo_code = "";
        $this->applied_promo_codes[] = $promo_code;
        $this->generate_invoice_items();
        $this->dispatch('toast', [
            'title' => 'Success!',
            'text'  => "{$promo_code->code_name} has been added!",
            'icon'  => 'success',
            'timer' => 3000,
        ]);
    }

    public function mount($slug)
    {
        $this->offer = Offer::where('slug', $slug)
            ->with('time_options')->first();

        if (empty($this->offer)) {
            abort(404);
        }

        $this->add_ons = ApplicableAddOn::where('offer_id', $this->offer->id)
            ->whereHas('add_on', function ($query) {
                $query->whereNull('deleted_at');
            })
            ->with('add_on')->get();
        $this->per_person_add_ons = $this->get_filtered_addons("per_person");
        $this->per_booking_add_ons = $this->get_filtered_addons("per_booking");

        if (!empty(request()->query('promo_code'))) {
            $this->default_promo_code = request()->query('promo_code');
        }

        session()->flash('page_title', trans('meta.title') . " | " . $this->offer->name);
    }

    public function render()
    {
        return view('livewire.booking.booking-form')
            ->layout('components.layouts.homepage', [
                "page_title" => "Nofa Resorts | Sign In",
                "header_text_main_color" => "#000000",
                "header_main_logo" => "/images/logo-black-fit.png"
            ]);
    }
}
