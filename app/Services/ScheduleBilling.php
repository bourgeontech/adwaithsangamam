<?php
namespace App\Services;
use Carbon\Carbon;
use App\Models\Master\BirthStar;
use App\Models\{Devotee,
    Counter,
    Star,
    Deity,
    Pooja,
    PaymentMode};
class ScheduleBilling 
{
    public function poojaDetails($pooja_details) {
        if($pooja_details){
            $data = array();

            foreach($pooja_details as $key => $pooja)
            {
                $start_date = $pooja->start_date;
                if($pooja->is_scheduled == 1){
                    
                    if($pooja->schedule_type == 'daily'){
                        $added_days = $pooja->no_of_days;
                        $to_date = $pooja->end_date;
                        // $to_date = Carbon::parse($start_date)->addDays($added_days - 1)->format('Y-m-d');
                        $schedules = BirthStar::whereBetween('birth_date',[$start_date,$to_date])->groupBy('birth_date')->get();

                        foreach($schedules as $key => $schedule){
                            $data[] = array(
                                'name' => $pooja->name,
                                'star' => $this->star_details($pooja->star_id), 
                                'star_id' => $pooja->star_id,
                                'deity' => $this->deity_details($pooja->deity_id),
                                'deity_id' => $pooja->deity_id,
                                'pooja' => $this->pooja_details($pooja->pooja_id),
                                'pooja_id' => $pooja->pooja_id,
                                'qty' => $pooja->qty,
                                'rate' => $pooja->rate,
                                'date' => $schedule->birth_date,
                                'date_star' => $schedule->name,
                                'time' => $pooja->time
                            );
                        }
                    }
                    elseif($pooja->schedule_type == 'weekly'){
                        $added_weeks = (int)$pooja->no_of_weeks;
                        $weekdays = $pooja->weekday_name;
                        $to_date = $pooja->end_date;
                        // $to_date = Carbon::parse($start_date)->addWeeks($added_weeks - 1)->format('Y-m-d');
                        $schedules = BirthStar::whereBetween('birth_date',[$start_date,$to_date])->where('day_of_day',$weekdays)->groupBy('birth_date')->get();
                        foreach($schedules as $key => $schedule){
                            $data[] = array(
                                'name' => $pooja->name,
                                'star' => $this->star_details($pooja->star_id), 
                                'star_id' => $pooja->star_id,
                                'deity' => $this->deity_details($pooja->deity_id),
                                'deity_id' => $pooja->deity_id,
                                'pooja' => $this->pooja_details($pooja->pooja_id),
                                'pooja_id' => $pooja->pooja_id,
                                'qty' => $pooja->qty,
                                'rate' => $pooja->rate,
                                'date' => $schedule->birth_date,
                                'date_star' => $schedule->name,
                                'time' => $pooja->time
                            );
                        }
                        
                    }
                    elseif($pooja->schedule_type == 'monthly'){
                        $added_months = $pooja->no_of_months;
                        $to_date = $pooja->end_date;
                        // $to_date = Carbon::parse($start_date)->addMonths($added_months - 1)->format('Y-m-d');
                        $month_star = $this->star_details($pooja->month_star);
                        $schedules = BirthStar::whereBetween('birth_date',[$start_date,$to_date])->where('name',$month_star)->groupBy('birth_date')->get();

                        foreach($schedules as $key => $schedule){
                            $data[] = array(
                                'name' => $pooja->name,
                                'star' => $this->star_details($pooja->star_id), 
                                'star_id' => $pooja->star_id,
                                'deity' => $this->deity_details($pooja->deity_id),
                                'deity_id' => $pooja->deity_id,
                                'pooja' => $this->pooja_details($pooja->pooja_id),
                                'pooja_id' => $pooja->pooja_id,
                                'qty' => $pooja->qty,
                                'rate' => $pooja->rate,
                                'date' => $schedule->birth_date,
                                'date_star' => $schedule->name,
                                'time' => $pooja->time
                            );
                        }
                    }
                    elseif($pooja->schedule_type == 'other'){
                        $added_months = $pooja->no_of_months;
                        $to_date = $pooja->end_date;
                        // $to_date = Carbon::parse($start_date)->addMonths($added_months - 1)->format('Y-m-d');
                        $special_star_id = $pooja->special_star_id;

                        $schedules = BirthStar::whereBetween('birth_date',[$start_date,$to_date])->where('other_code',$special_star_id)->groupBy('birth_date')->get();
                        foreach($schedules as $key => $schedule){
                            $data[] = array(
                                'name' => $pooja->name,
                                'star' => $this->star_details($pooja->star_id), 
                                'star_id' => $pooja->star_id,
                                'deity' => $this->deity_details($pooja->deity_id),
                                'deity_id' => $pooja->deity_id,
                                'pooja' => $this->pooja_details($pooja->pooja_id),
                                'pooja_id' => $pooja->pooja_id,
                                'qty' => $pooja->qty,
                                'rate' => $pooja->rate,
                                'date' => $schedule->birth_date,
                                'date_star' => $schedule->name,
                                'time' => $pooja->time
                            );
                        }
                    }
                }
                // else{
                //     $data[] = array(
                //         'name' => $pooja->name,
                //         'star' => $this->star_details($pooja->star_id), 
                //         'star_id' => $pooja->star_id,
                //         'deity' => $this->deity_details($pooja->deity_id),
                //         'deity_id' => $pooja->deity_id,
                //         'pooja' => $this->pooja_details($pooja->pooja_id),
                //         'pooja_id' => $pooja->pooja_id,
                //         'qty' => $pooja->qty,
                //         'rate' => $pooja->rate,
                //         'start_date' => $start_date,
                //         'date_star' => '',
                //     );
                // }
                
            }
        }
            
        return $data;
    }

    public function customer_details($id){
        return Devotee::find($id)->name ?? 'Walk-in Devotee';
    }

    public function counter_details($id){
        return Counter::find($id)->name ?? '';
    }

    public function star_details($id){
        return Star::find($id)->name ?? '';
    }

    public function deity_details($id){
        return Deity::find($id)->name ?? '';
    }

    public function special_star_details($id){
        return BirthStar::where('other_code',$id)->first()->other_name ?? '';
    }

    public function pooja_details($id){
        return Pooja::find($id)->name ?? '';
    }
    
    public function payment_mode_details($id){
        return PaymentMode::find($id)->name ?? '';
    }
}
?>