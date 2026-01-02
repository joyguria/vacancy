<?php
namespace App\Livewire;

use Livewire\Component;
use App\Models\Candidate;
use App\Models\Address;
use App\Models\Setting;
use App\Models\Education;

class FormContent extends Component
{
    // public $months = ['january', 'february', 'march', 'april', 'may', 'june', 'july', 'august', 'september', 'october', 'november', 'december'];
    public $months = [
        1 => 'January',
        2 => 'February',
        3 => 'March',
        4 => 'April',
        5 => 'May',
        6 => 'June',
        7 => 'July',
        8 => 'August',
        9 => 'September',
        10 => 'October',
        11 => 'November',
        12 => 'December',
    ];

    public $step = 1;
    public $totalSteps = 5;
  
    // Form Fields
    public $name, $parent_name, $husband, $mobile, $whatsapp, $email, $adhaar_no, $institute_name;
    public $day = "";
    public $month = "";
    public $year = "";
    public $marital_status = "married";
    public $category = "gen";
     public $gender = "male";

    public $village, $ward_no, $panchayat, $post_office, $police_station, $block, $district, $state, $pin_code;

    public $exam_medium = "hindi";
    public $exam_subject = "hindi";
    public $exam_center = "block";
    public $exam_level = "teachers";
    public $teaching_class = "nur-ukg";

    public $tenth = ['roll_no' => null, 'roll_code' => null, 'percentage' => '', 'subject' => '', 'obtained_marks' => null, 'total_marks' => null, 'pass_year' => null];
    public $twelve = ['roll_no' => null, 'roll_code' => null, 'percentage' => '', 'subject' => '', 'obtained_marks' => null, 'total_marks' => null, 'pass_year' => null];
    public $graduate = ['roll_no' => null, 'roll_code' => null, 'percentage' => '', 'subject' => '', 'obtained_marks' => null, 'total_marks' => null, 'pass_year' => null];
    public $other = ['roll_no' => null, 'roll_code' => null, 'percentage' => '', 'subject' => '', 'obtained_marks' => null, 'total_marks' => null, 'pass_year' => null];
    // public $particular = ['roll no.', 'roll code', 'percentage', 'subject', 'obtained marks', 'total marks', 'pass year'];

    public $payment_amount = 0;

    public function nextStep()
    {
        $this->validateSteps($this->step);
        $this->step++;
    }

    public function prevStep()
    {
        $this->step--;
    }

    public function placeholder()
    {
        return <<<'HTML'
        <div>
            <flux:skeleton.group animate="shimmer">
                <flux:skeleton.line class="mb-2 w-1/4" />
                <flux:skeleton.line />
                <flux:skeleton.line />
                <flux:skeleton.line class="w-3/4" />
            </flux:skeleton.group>
            loading...
        </div>
        HTML;
    }

    public function validateSteps()
    {
        if ($this->step == 1) {
            $this->validate([
                'name' => 'required|string', 
                'parent_name' => 'required|string',
                'husband' => 'nullable|string',
                'day' => 'required|integer',
                'month' => 'required|integer',
                'year' => 'required|integer',
                'mobile' => 'required|integer',
                'whatsapp' => 'nullable',                
                'email' => 'required|email',
                'adhaar_no' => 'required|integer',
                'marital_status' => 'required',
                'category' => 'required',
                'gender' => 'required'
            ]);
        } elseif ($this->step == 2) {
            $this->validate([
                'village' => 'required|string',
                'ward_no' => 'required|string',
                'panchayat' => 'required|string',
                'post_office' => 'required|string',
                'police_station' => 'required|string',
                'block' => 'required|string',
                'district' => 'required|string',
                'state' => 'required|string',
                'pin_code' => 'required|numeric'
            ]);
        }elseif ($this->step == 3) {
            $this->validate([
                'exam_medium' => 'required',
                'exam_subject' => 'required',
                'exam_center' => 'required',
                'police_station' => 'required',
                'exam_level' => 'required',
                'teaching_class' => 'required',
                'institute_name' => 'nullable'
            ]);
        }elseif ($this->step == 4) {
            $this->validate([
                'tenth.roll_no' => 'required|numeric',
                'tenth.roll_code' => 'required|numeric',
                'tenth.percentage' => 'required|string',
                'tenth.subject' => 'required|string',
                'tenth.obtained_marks' => 'required|numeric',
                'tenth.total_marks' => 'required|numeric',
                'tenth.pass_year' => 'required|digits:4',

                'twelve.roll_no' => 'required|numeric',
                'twelve.roll_code' => 'required',
                'twelve.percentage' => 'required|string',
                'twelve.subject' => 'required|string',
                'twelve.obtained_marks' => 'required|numeric',
                'twelve.total_marks' => 'required|numeric',
                'twelve.pass_year' => 'required|digits:4',

                'graduate.roll_no' => 'nullable|numeric',
                'graduate.roll_code' => 'nullable',
                'graduate.percentage' => 'nullable|string',
                'graduate.subject' => 'nullable|string',
                'graduate.obtained_marks' => 'nullable|numeric',
                'graduate.total_marks' => 'nullable|numeric',
                'graduate.pass_year' => 'nullable|digits:4',

                'other.roll_no' => 'nullable|numeric',
                'other.roll_code' => 'nullable',
                'other.percentage' => 'nullable|string',
                'other.subject' => 'nullable|string',
                'other.obtained_marks' => 'nullable|numeric',
                'other.total_marks' => 'nullable|numeric',
                'other.pass_year' => 'nullable|digits:4',
            ]);
        }
    }

    public function submit()
    {
        $this->validateSteps();
        // Save to Database
        $regno = $this->generateUniqueCode();
        $dob = $this->year.'-'.$this->month.'-'.$this->day;
        if($this->teaching_class == 'nur-ukg'){
            $payment_amount = 720;
        } else if ($this->teaching_class == 'one-four'){
            $payment_amount = 820;
        } else {
            $payment_amount = 850;
        }
        $candidate = Candidate::create([
            'regno' => $regno,
            'name' => $this->name,
            'parent_name' => $this->parent_name,
            'husband' => $this->husband,
            'dob' => $dob,
            'mobile' => $this->mobile,
            'whatsapp' => $this->whatsapp,            
            'email' => $this->email,
            'adhaar_no' => $this->adhaar_no,
            'marital_status' => $this->marital_status,
            'category' => $this->category,
            'gender' => $this->gender
        ]);
        if($candidate){
            Address::create([
                'candidate_id' => $candidate->id,
                'village' => $this->village,
                'ward_no' => $this->ward_no,
                'panchayat' => $this->panchayat,
                'post_office' => $this->post_office,
                'police_station' => $this->police_station,
                'block' => $this->block,
                'district' => $this->district,
                'state' => $this->state,
                'pin_code' => $this->pin_code
            ]);           
            Setting::create([
                'candidate_id' => $candidate->id,
                'exam_medium' => $this->exam_medium,
                'exam_subject' => $this->exam_subject,
                'exam_center' => $this->exam_center,
                'exam_level' => $this->exam_level,
                'teaching_class' => $this->teaching_class,
                'institute' => $this->institute_name,
                'exam_fee' => $payment_amount
            ]);           
            Education::create([
                'candidate_id' => $candidate->id,
                'tenth' => $this->tenth,
                'twelve' => $this->twelve,
                'graduate' => $this->graduate,
                'other' => $this->other               
            ]);
        }

        // session()->flash('message', 'Student registered successfully!');    
        $this->dispatch('notify', message: 'Registration successful!');
        // return redirect()->to('/students');
    }

    public function generateUniqueCode()
    {
        // 1. Get the last record from the database
        $lastRecord = Candidate::latest('id')->first();

        if (!$lastRecord || !$lastRecord->regno) {
            // Start from 1 if no records exist
            $numeric = 1;
        } else {
            // 2. Extract numeric part (Assuming format is GG00001)
            // This removes the "GG" prefix and converts the rest to an integer
            $numeric = (int) substr($lastRecord->regno, 2) + 1;
        }

        // 3. Format back to GG + 5 digits (00001)
        return 'GG' . str_pad($numeric, 5, '0', STR_PAD_LEFT);
    }

    public function render()
    {
        return view('livewire.form-content');
    }
}