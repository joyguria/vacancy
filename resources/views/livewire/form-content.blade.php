<div>
     <div class="form-wrapper">
        <div x-data="{ step: @entangle('step') }">
            <form><!-- wire:submit.prevent="submit" -->
                <div class="mb-4 flex space-x-4">
                    <template x-for="i in $wire.totalSteps">
                        <div :class="step >= i ? 'bg-blue-500' : 'bg-gray-300'" class="h-2 w-full rounded"></div>
                    </template>
                </div>

                <div x-show="step === 1" x-transition>
                    <h2 class="text-xl font-bold">Step 1: Personal Details</h2>

                    <div class="mt-5 grid grid-cols-1 md:grid-cols-3 gap-y-4 gap-x-3">
                        <flux:field>
                            <flux:label badge="Required">Candidate Name</flux:label>
                            <flux:input wire:model="name" type="text" autocomplete="off" placeholder="Enter candidate full name" />
                            <flux:error name="name" class="text-red-500 text-sm"/>
                        </flux:field>

                        <flux:field>
                            <flux:label badge="Required">S/D/O</flux:label>
                            <flux:input wire:model="parent_name" type="text" placeholder="Enter S/D/O" />
                            <flux:error name="parent_name" />
                        </flux:field>

                        <flux:field>
                            <flux:label badge="Optional">Husband Name</flux:label>
                            <flux:input wire:model="husband" type="text" placeholder="Enter husband name if available" />
                            <flux:error name="husband" />
                        </flux:field>
                    </div>

                    <div class="mt-5 grid grid-cols-1 md:grid-cols-3 gap-y-4 gap-x-3">
                        <flux:field>        
                            <div class="mb-2">
                                <flux:label size="lg" badge="Required">Date of Birth</flux:label>
                            </div>
                            <div class="flex flex-row gap-2">
                                <div class="basis-30">
                                    <flux:select wire:model="day" placeholder="Day">
                                        <template x-for="i in 31" :key="i">
                                            <option x-text="i" :value="i"></option>
                                        </template>
                                    </flux:select>
                                    <flux:error name="day" />
                                </div>
                            <div class="basis-40">
                                    <flux:select wire:model="month" placeholder="Month">
                                        @foreach ($months as $value => $label)
                                            <flux:select.option value="{{ $value }}">
                                                {{ ucfirst($label) }}
                                            </flux:select.option>
                                        @endforeach
                                    </flux:select>
                                    <flux:error name="month" />
                                </div>
                                <div class="basis-30">
                                    <flux:select wire:model="year" placeholder="Year" x-data="{ start: 1980, end: new Date().getFullYear() }">
                                        <template x-for="year in (end - start + 1)" :key="year">
                                            <option 
                                                :value="start + year - 1"
                                                x-text="start + year - 1">
                                            </option>
                                        </template>
                                    </flux:select>      
                                    <flux:error name="year" />            
                                </div>
                            </div>
                        </flux:field>

                        <flux:field>
                            <flux:label badge="Required">Mobile No.</flux:label>
                            <flux:input wire:model="mobile" type="number" max="10" placeholder="Enter valid mobile no." />
                            <flux:error name="mobile" />
                        </flux:field>

                        <flux:field>
                            <flux:label badge="Optional">Whatsapp No.</flux:label>
                            <flux:input wire:model="whatsapp" type="number" max="10" placeholder="Enter whatsapp no." />
                            <flux:error name="whatsapp" />
                        </flux:field>
                    </div>

                    <div class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-3">
                        <flux:field>
                            <flux:label badge="Required">Email Address</flux:label>
                            <flux:input wire:model="email" type="email" placeholder="Enter valid email address" />
                            <flux:text color="indigo">You will get all exam notification in email.</flux:text>
                            <flux:error name="email" />                            
                        </flux:field>

                        <flux:field>
                            <flux:label badge="Required">Aadhaar Number</flux:label>
                            <flux:input wire:model="adhaar_no" type="number" placeholder="Enter adhaar number" />
                            <flux:error name="adhaar_no" />
                        </flux:field>
                    </div>

                    <div class="mt-5 grid grid-cols-1 md:grid-cols-3 gap-y-4 gap-x-3">
                        <flux:field>
                            <flux:radio.group wire:model="marital_status" label="Marital Status" badge="Required">
                                <div class="flex gap-3">
                                    <flux:radio value="married" label="Married" checked />
                                    <flux:radio value="unmarried" label="Unmarried" />
                                </div>
                            </flux:radio.group>
                        </flux:field>

                        <flux:field>
                            <flux:radio.group wire:model="category" label="Category" badge="Required">
                                <div class="flex gap-3">
                                    <flux:radio value="gen" label="Gen" checked />
                                    <flux:radio value="obc" label="OBC" />
                                    <flux:radio value="sc" label="SC" />
                                    <flux:radio value="st" label="ST" />
                                </div>
                            </flux:radio.group>
                        </flux:field>

                        <flux:field>
                            <flux:radio.group wire:model="gender" label="Gender" badge="Required">
                                <div class="flex gap-3">
                                    <flux:radio value="male" label="Male" checked />
                                    <flux:radio value="female" label="Female" />
                                    <flux:radio value="other" label="Other" />
                                </div>
                            </flux:radio.group>
                        </flux:field>
                    </div>
                </div>

                <div x-show="step === 2" x-transition>
                    <h2 class="text-xl font-bold">Step 2: Address Details</h2>
                    <!-- <flux:input label="Street address line 1" placeholder="123 Main St" class="max-w-sm" /> -->
                    <div class="grid grid-cols-1 gap-y-6 gap-x-4 md:grid-cols-3 mt-5">

                        <flux:field>
                            <flux:label badge="Required">Village</flux:label>
                            <flux:input badge="Required" type="text" wire:model="village" placeholder="Enter village name" />
                            <flux:error name="village" />
                        </flux:field>

                        <flux:field>
                            <flux:label badge="Required">Ward No.</flux:label>
                            <flux:input badge="Required" type="text" wire:model="ward_no" placeholder="Enter ward no." />
                            <flux:error name="ward_no" />
                        </flux:field>

                        <flux:field>
                            <flux:label badge="Required">Panchayat</flux:label>
                            <flux:input badge="Required" type="text" wire:model="panchayat" placeholder="Enter panchayat name" />
                            <flux:error name="panchayat" />
                        </flux:field>

                        <flux:field>
                            <flux:label badge="Required">Post Office</flux:label>
                            <flux:input badge="Required" type="text" wire:model="post_office" placeholder="Enter post office" />
                            <flux:error name="post_office" />
                        </flux:field>

                        <flux:field>
                            <flux:label badge="Required">Police Station</flux:label>
                            <flux:input badge="Required" type="text" wire:model="police_station" placeholder="Enter police station" />
                            <flux:error name="police_station" />
                        </flux:field>

                        <flux:field>
                            <flux:label badge="Required">Block</flux:label>
                            <flux:input badge="Required" type="text" wire:model="block" placeholder="Enter block name" />
                            <flux:error name="block" />
                        </flux:field>

                        <flux:field>
                            <flux:label badge="Required">District</flux:label>
                            <flux:input badge="Required" type="text" wire:model="district" placeholder="Enter district name" />
                            <flux:error name="district" />
                        </flux:field>
                        
                        <flux:field>
                            <flux:label badge="Required">State</flux:label>
                            <flux:input badge="Required" type="text" wire:model="state" placeholder="Enter state name" />
                            <flux:error name="state" />
                        </flux:field> 

                        <flux:field>
                            <flux:label badge="Required">Pin Code</flux:label>
                            <flux:input badge="Required" type="number" wire:model="pin_code" placeholder="Enter pin code" />
                            <flux:error name="pin_code" />
                        </flux:field>
                                       
                    </div>
                </div>

                <div x-show="step === 3" x-transition>
                    <flux:text class="mb-4 text-2xl text-zinc-100">Step 3: Experience Details</flux:text>

                    <div class="">
                        <flux:field class="mt-5">
                            <flux:radio.group wire:model="exam_medium" label="Exam Medium" badge="Required">
                                <div class="flex gap-3">
                                    <flux:radio value="hindi" label="Hindi" checked />
                                    <flux:radio value="english" label="English" />
                                </div>
                            </flux:radio.group>
                        </flux:field>

                        <flux:field class="mt-5">
                            <flux:radio.group wire:model="exam_subject" label="Exam Subject" badge="Required">
                                <div class="flex gap-3">
                                    <flux:radio value="hindi" label="Hindi" checked />
                                    <flux:radio value="english" label="English" />
                                    <flux:radio value="g.k." label="G.K." />
                                    <flux:radio value="evs" label="EVS" />
                                    <flux:radio value="math" label="Math" />
                                </div>
                            </flux:radio.group>
                        </flux:field>

                        <flux:field class="mt-5">
                            <flux:radio.group wire:model="exam_center" label="Exam Center" badge="Required">
                                <div class="flex gap-3">
                                    <flux:radio value="block" label="Block" checked />
                                    <flux:radio value="district" label="District" />
                                    <flux:radio value="sub division" label="Sub Division" />
                                </div>
                            </flux:radio.group>
                        </flux:field>

                        <flux:field class="mt-5">
                            <flux:radio.group wire:model="exam_level" label="Level" badge="Required">
                                <div class="flex gap-3">
                                    <flux:radio value="teachers" label="Teachers" checked />
                                    <flux:radio value="clouster" label="Clouster" />
                                    <flux:radio value="block" label="Block" />
                                    <flux:radio value="district" label="District" />
                                </div>
                            </flux:radio.group>
                        </flux:field>

                        <flux:field class="mt-5">
                            <flux:radio.group wire:model="teaching_class" label="Apply for Class" badge="Required">
                                <div class="flex gap-3">
                                    <flux:radio value="nur-ukg" label="Nur-UKG" checked />
                                    <flux:radio value="one-four" label="One-four" />
                                    <flux:radio value="five-eight" label="Five-Eight" />
                                </div>
                            </flux:radio.group>
                        </flux:field>

                        <flux:field class="mt-5">
                            <flux:input label="Name of Institute" badge="Optional" wire:model="institute_name" placeholder="Enter name of institute" />
                        </flux:field>
                    </div>
                </div>

                <div x-show="step === 4" x-transition>
                    <flux:text class="mb-4 text-2xl text-zinc-100">Step 4: Education Details</flux:text>
                                     
                    <div class="overflow-x-auto rounded-lg border border-zinc-200 dark:border-zinc-700 mt-5">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-zinc-50 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-100">
                                <tr>
                                    <th class="px-4 py-3 font-bold border-b border-zinc-200 dark:border-zinc-700">Education</th>
                                    <th class="px-4 py-3 font-bold border-b border-zinc-200 dark:border-zinc-700">10<sup>th</sup>
                                    </th>
                                    <th class="px-4 py-3 font-bold border-b border-zinc-200 dark:border-zinc-700">12<sup>th</sup>
                                    </th>
                                    <th class="px-4 py-3 font-bold border-b border-zinc-200 dark:border-zinc-700">Graduate</th>
                                    <th class="px-4 py-3 font-bold border-b border-zinc-200 dark:border-zinc-700">Other</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700 bg-white dark:bg-zinc-800">
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                    <td class="px-4 py-3 font-medium">Roll No.</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        <flux:input type="number" class="min-w-[10rem] max-w-xs" class:input="font-mono" wire:model="tenth.roll_no" placeholder="10th Roll No." />
                                        <flux:error name="tenth.roll_no"/>
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        <flux:input type="number" class="min-w-[10rem] max-w-xs" class:input="font-mono" wire:model="twelve.roll_no" placeholder="12th Roll No." />
                                        <flux:error name="twelve.roll_no"/>
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        <flux:input type="number" class="min-w-[10rem] max-w-xs" class:input="font-mono" wire:model="graduate.roll_no" placeholder="Graduate Roll No." />
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        <flux:input type="number" class="min-w-[10rem] max-w-xs" class:input="font-mono" wire:model="other.roll_no" placeholder="Other" />
                                    </td>
                                </tr>
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                    <td class="px-4 py-3 font-medium">Roll Code</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        <flux:input type="number" class="min-w-[10rem] max-w-xs" class:input="font-mono" wire:model="tenth.roll_code" placeholder="10th Roll Code" />
                                        <flux:error name="tenth.roll_code"/>
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        <flux:input type="number" class="min-w-[10rem] max-w-xs" class:input="font-mono" wire:model="twelve.roll_code" placeholder="12th Roll Code" />
                                        <flux:error name="twelve.roll_code"/>
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        <flux:input type="number" class="min-w-[10rem] max-w-xs" class:input="font-mono" wire:model="graduate.roll_code" placeholder="Graduate Roll Code" />
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        <flux:input type="number" class="min-w-[10rem] max-w-xs" class:input="font-mono" wire:model="other.roll_code" placeholder="Other" />
                                    </td>
                                </tr>
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                    <td class="px-4 py-3 font-medium">Percentage(%) or Grade A,B,C</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        <flux:input type="text" class="min-w-[10rem] max-w-xs" class:input="font-mono" wire:model="tenth.percentage" placeholder="10th Percentage" />
                                        <flux:error name="tenth.percentage"/>
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        <flux:input type="text" class="min-w-[10rem] max-w-xs" class:input="font-mono" wire:model="twelve.percentage" placeholder="12th Percentage" />
                                        <flux:error name="twelve.percentage"/>
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        <flux:input type="text" class="min-w-[10rem] max-w-xs" class:input="font-mono" wire:model="graduate.percentage" placeholder="Graduate Percentage" />
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        <flux:input type="text" class="min-w-[10rem] max-w-xs" class:input="font-mono" wire:model="other.percentage" placeholder="Other" />
                                    </td>
                                </tr>
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                    <td class="px-4 py-3 font-medium">Subject</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        <flux:input type="text" class="min-w-[10rem] max-w-xs" class:input="font-mono" wire:model="tenth.subject" placeholder="10th Subject" />
                                        <flux:error name="tenth.subject"/>
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        <flux:input type="text" class="min-w-[10rem] max-w-xs" class:input="font-mono" wire:model="twelve.subject" placeholder="12th Subject" />
                                        <flux:error name="twelve.subject"/>
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        <flux:input type="text" class="min-w-[10rem] max-w-xs" class:input="font-mono" wire:model="graduate.subject" placeholder="Graduate Subject" />
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        <flux:input type="text" class="min-w-[10rem] max-w-xs" class:input="font-mono" wire:model="other.subject" placeholder="Other" />
                                    </td>
                                </tr>
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                    <td class="px-4 py-3 font-medium">Obtained Mark</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        <flux:input type="number" class="min-w-[10rem] max-w-xs" class:input="font-mono" wire:model="tenth.obtained_marks" placeholder="10th Obtained Mark" />
                                        <flux:error name="tenth.obtained_marks"/>
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        <flux:input type="number" class="min-w-[10rem] max-w-xs" class:input="font-mono" wire:model="twelve.obtained_marks" placeholder="12th Obtained Mark" />
                                        <flux:error name="twelve.obtained_marks"/>
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        <flux:input type="number" class="min-w-[10rem] max-w-xs" class:input="font-mono" wire:model="graduate.obtained_marks" placeholder="Graduate Obtained Mark" />
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        <flux:input type="number" class="min-w-[10rem] max-w-xs" class:input="font-mono" wire:model="other.obtained_marks" placeholder="Other" />
                                    </td>
                                </tr>
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                    <td class="px-4 py-3 font-medium">Total Marks</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        <flux:input type="number" class="min-w-[10rem] max-w-xs" class:input="font-mono" wire:model="tenth.total_marks" placeholder="10th Total Marks" />
                                        <flux:error name="tenth.total_marks"/>
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        <flux:input type="number" class="min-w-[10rem] max-w-xs" class:input="font-mono" wire:model="twelve.total_marks" placeholder="12th Total Marks" />
                                        <flux:error name="twelve.total_marks"/>
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        <flux:input type="number" class="min-w-[10rem] max-w-xs" class:input="font-mono" wire:model="graduate.total_marks" placeholder="Graduate Total Marks" />
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        <flux:input type="number" class="min-w-[10rem] max-w-xs" class:input="font-mono" wire:model="other.total_marks" placeholder="Other" />
                                    </td>
                                </tr>
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                    <td class="px-4 py-3 font-medium">Pass Year</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        <flux:input type="number" class="min-w-[10rem] max-w-xs" class:input="font-mono" wire:model="tenth.pass_year" placeholder="10th Pass Year" />
                                        <flux:error name="tenth.pass_year"/>
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        <flux:input type="number" class="min-w-[10rem] max-w-xs" class:input="font-mono" wire:model="twelve.pass_year" placeholder="12th Pass Year" />
                                        <flux:error name="twelve.pass_year"/>
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        <flux:input type="number" class="min-w-[10rem] max-w-xs" class:input="font-mono" wire:model="graduate.pass_year" placeholder="Graduate Pass Year" />
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        <flux:input type="number" class="min-w-[10rem] max-w-xs" class:input="font-mono" wire:model="other.pass_year" placeholder="Other" />
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div x-show="step === 5" x-transition>
                    <flux:heading size="xl">Application Preview</flux:heading>

                    <div class="grid grid-cols-2 gap-3 mt-5">
                        <div class="border-b-1 border-gray-400 w-full">Candidate&nbsp;Name: {{$name}}</div> 
                        <div class="border-b-1 border-gray-400 w-full">S/D/O: {{$parent_name}}</div>                        
                    </div>

                    <div class="grid grid-cols-2 gap-3 mt-5">
                       <div class="border-b-1 border-gray-400 w-full">Husband Name: {{$husband}}</div>
                        <div class="border-b-1 border-gray-400 w-full">D.O.B.: {{$day}}-{{$month}}-{{$year}}</div>                   
                    </div>

                    <div class="grid grid-cols-2 gap-3 mt-5">
                        <div class="flex gap-4 *:gap-x-2 border-b-1 border-gray-400 w-full">
                            <div>Married: [{!! $marital_status=='married' ? '&#10004;':'&nbsp;&nbsp;' !!}]</div>
                            <div>Unmarried: [{!! $marital_status=='unmarried' ? '&#10004;':'&nbsp;&nbsp;' !!}]</div> 
                        </div>   
                        <div class="flex gap-4 *:gap-x-2 border-b-1 border-gray-400 w-full">
                            <div>Category: </div>
                            <div class="flex gap-4">
                                <div>Gen: [{!! $category=='gen' ? '&#10004;':'&nbsp;&nbsp;' !!}]</div> 
                                <div>OBC: [{!! $category=='obc' ? '&#10004;':'&nbsp;&nbsp;' !!}]</div> 
                                <div>SC: [{!! $category=='sc' ? '&#10004;':'&nbsp;&nbsp;' !!}]</div> 
                                <div>ST: [{!! $category=='st' ? '&#10004;':'&nbsp;&nbsp;' !!}]</div> 
                            </div> 
                        </div>                 
                    </div>

                    <div class="mt-5">                         
                        <div class="flex gap-4 *:gap-x-2 border-b-1 border-gray-400 w-full">
                            <div>Gender: </div>
                            <div class="flex gap-4">
                                <div>Male: [{!! $gender=='male' ? '&#10004;':'&nbsp;&nbsp;' !!}]</div> 
                                <div>Female: [{!! $gender=='female' ? '&#10004;':'&nbsp;&nbsp;' !!}]</div> 
                                <div>Other: [{!! $gender=='other' ? '&#10004;':'&nbsp;&nbsp;' !!}]</div> 
                            </div> 
                        </div>                 
                    </div>

                    <div class="grid grid-cols-3 gap-3 mt-5">
                        <div class="border-b-1 border-gray-400 w-full">Email Address: {{$email}}</div> 
                        <div class="border-b-1 border-gray-400 w-full">Mobile No.: {{$mobile}}</div> 
                        <div class="border-b-1 border-gray-400 w-full">Whatsapp: {{$whatsapp}}</div>                        
                    </div>

                    <div class="grid grid-cols-3 gap-3 mt-5">
                        <div class="col-span-2 border-b-1 border-gray-400 w-full">Adhaar No.: {{$adhaar_no}}</div>
                    </div>

                    <div class="overflow-x-auto rounded-lg border border-zinc-200 dark:border-zinc-700 mt-5">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-zinc-50 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-100">
                                <tr>
                                    <th class="px-4 py-3 font-bold border-b border-zinc-200 dark:border-zinc-700">Education</th>
                                    <th class="px-4 py-3 font-bold border-b border-zinc-200 dark:border-zinc-700">10<sup>th</sup>
                                    </th>
                                    <th class="px-4 py-3 font-bold border-b border-zinc-200 dark:border-zinc-700">12<sup>th</sup>
                                    </th>
                                    <th class="px-4 py-3 font-bold border-b border-zinc-200 dark:border-zinc-700">Graduate</th>
                                    <th class="px-4 py-3 font-bold border-b border-zinc-200 dark:border-zinc-700">Other</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700 bg-white dark:bg-zinc-800">
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                    <td class="px-4 py-3 font-medium">Roll No.</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                       {{$tenth['roll_no']}}
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        {{$twelve['roll_no']}}
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                      {{$graduate['roll_no']}}
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        {{$other['roll_no']}}
                                    </td>
                                </tr>
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                    <td class="px-4 py-3 font-medium">Roll Code</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                       {{$tenth['roll_code']}}
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                       {{$twelve['roll_code']}}
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        {{$graduate['roll_code']}}
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                       {{$other['roll_code']}}
                                    </td>
                                </tr>
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                    <td class="px-4 py-3 font-medium">Percentage(%) or Grade A,B,C</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                      {{$tenth['percentage']}}
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        {{$twelve['percentage']}}
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        {{$graduate['percentage']}}
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        {{$other['percentage']}}
                                    </td>
                                </tr>
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                    <td class="px-4 py-3 font-medium">Subject</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">{{$tenth['subject']}}</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">{{$twelve['subject']}}</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">{{$graduate['subject']}}</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">{{$other['subject']}}</td>
                                </tr>
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                    <td class="px-4 py-3 font-medium">Obtained Mark</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">{{$tenth['obtained_marks']}}</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">{{$twelve['obtained_marks']}}</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">{{$graduate['obtained_marks']}}</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">{{$other['obtained_marks']}}</td>
                                </tr>
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                    <td class="px-4 py-3 font-medium">Total Marks</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">{{$tenth['total_marks']}}</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">{{$twelve['total_marks']}}</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">{{$graduate['total_marks']}}</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">{{$other['total_marks']}}</td>
                                </tr>
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                    <td class="px-4 py-3 font-medium">Pass Year</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">{{$tenth['pass_year']}}</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">{{$twelve['pass_year']}}</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">{{$graduate['pass_year']}}</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">{{$other['pass_year']}}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-5">                         
                        <div class="flex gap-4 *:gap-x-2 border-b-1 border-gray-400 w-full">
                            <div>Exam Medium: </div>
                            <div class="flex gap-4">
                                <div>Hindi: [{!! $exam_medium=='hindi' ? '&#10004;':'&nbsp;&nbsp;' !!}]</div> 
                                <div>English: [{!! $exam_medium=='english' ? '&#10004;':'&nbsp;&nbsp;' !!}]</div> 
                            </div> 
                        </div>                 
                    </div>
                    <div class="mt-5">                         
                        <div class="flex gap-4 *:gap-x-2 border-b-1 border-gray-400 w-full">
                            <div>Exam Subject: </div>
                            <div class="flex gap-4">
                                <div>Hindi: [{!! $exam_subject=='hindi' ? '&#10004;':'&nbsp;&nbsp;' !!}]</div> 
                                <div>English: [{!! $exam_subject=='english' ? '&#10004;':'&nbsp;&nbsp;' !!}]</div> 
                                <div>G.K.: [{!! $exam_subject=='g.k.' ? '&#10004;':'&nbsp;&nbsp;' !!}]</div> 
                                <div>EVS: [{!! $exam_subject=='evs' ? '&#10004;':'&nbsp;&nbsp;' !!}]</div> 
                                <div>MATH: [{!! $exam_subject=='math' ? '&#10004;':'&nbsp;&nbsp;' !!}]</div> 
                            </div> 
                        </div>                 
                    </div>
                    <div class="mt-5">                         
                        <div class="flex gap-4 *:gap-x-2 border-b-1 border-gray-400 w-full">
                            <div>Exam Center: </div>
                            <div class="flex gap-4">
                                <div>Block: [{!! $exam_center=='block' ? '&#10004;':'&nbsp;&nbsp;' !!}]</div> 
                                <div>District: [{!! $exam_center=='district' ? '&#10004;':'&nbsp;&nbsp;' !!}]</div> 
                                <div>Sub Division: [{!! $exam_center=='sub division' ? '&#10004;':'&nbsp;&nbsp;' !!}]</div> 
                            </div> 
                        </div>                 
                    </div>                  

                    <div class="grid grid-cols-2 gap-3 mt-5">
                        <div class="border-b-1 border-gray-400 w-full">Village: {{$village}}</div> 
                        <div class="border-b-1 border-gray-400 w-full">Ward No.: {{$ward_no}}</div>                        
                    </div>

                    <div class="grid grid-cols-2 gap-3 mt-5">
                        <div class="border-b-1 border-gray-400 w-full">Panchayat: {{$panchayat}}</div> 
                        <div class="border-b-1 border-gray-400 w-full">Post Office: {{$post_office}}</div>                        
                    </div>

                    <div class="grid grid-cols-2 gap-3 mt-5">
                        <div class="border-b-1 border-gray-400 w-full">Police Station: {{$police_station}}</div> 
                        <div class="border-b-1 border-gray-400 w-full">Block: {{$block}}</div>                        
                    </div>
                    <div class="grid grid-cols-2 gap-3 mt-5">
                        <div class="border-b-1 border-gray-400 w-full">District: {{$district}}</div> 
                        <div class="border-b-1 border-gray-400 w-full">State: {{$state}}</div>                        
                    </div>
                    <div class="grid grid-cols-2 gap-3 mt-5">
                        <div class="border-b-1 border-gray-400 w-full">Pin Code: {{$pin_code}}</div> 
                        <div class="border-b-1 border-gray-400 w-full"></div>                        
                    </div>

                    <div class="mt-5">                         
                        <div class="flex gap-4 *:gap-x-2 border-b-1 border-gray-400 w-full">
                            <div>Level: </div>
                            <div class="flex gap-4">
                                <div>Teachers: [{!! $exam_level=='teachers' ? '&#10004;':'&nbsp;&nbsp;' !!}]</div> 
                                <div>Clouster: [{!! $exam_level=='clouster' ? '&#10004;':'&nbsp;&nbsp;' !!}]</div> 
                                <div>Block: [{!! $exam_level=='block' ? '&#10004;':'&nbsp;&nbsp;' !!}]</div> 
                                <div>District: [{!! $exam_level=='district' ? '&#10004;':'&nbsp;&nbsp;' !!}]</div> 
                            </div> 
                        </div>                 
                    </div>

                     <div class="mt-5">                         
                        <div class="flex gap-4 *:gap-x-2 border-b-1 border-gray-400 w-full">
                            <div>Choose Class: </div>
                            <div class="flex gap-4">
                                <div>Nur-UKG: [{!! $teaching_class=='nur-ukg' ? '&#10004;':'&nbsp;&nbsp;' !!}]</div> 
                                <div>One-Four: [{!! $teaching_class=='one-four' ? '&#10004;':'&nbsp;&nbsp;' !!}]</div> 
                                <div>Five-Eight: [{!! $teaching_class=='five-eight' ? '&#10004;':'&nbsp;&nbsp;' !!}]</div> 
                            </div> 
                        </div>                 
                    </div>                    

                </div>

                <!--
                <div x-show="step === 6" x-transition>
                    <flux:heading size="xl">Payment Information</flux:heading>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-5">
                        <div class="col-span-2">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-2">
                                <flux:field>
                                    <flux:input type="text" disabled label="Candidate Name" wire:model="name" />
                                </flux:field>
                                <flux:field>
                                    <flux:input type="text" disabled label="Mobile No." wire:model="mobile" />
                                </flux:field>
                                <flux:field>
                                    <flux:input type="text" disabled label="Email Address" wire:model="email" />
                                </flux:field>
                            </div>
                            <div class="mt-5">                         
                                <div class="flex gap-4">
                                    <div>Applied Class: </div>
                                    <div>
                                        <flux:text color="blue" class="uppercase">[&#10004;]&nbsp;{{ $teaching_class }}</flux:text>
                                    </div> 
                                </div>                 
                            </div>   
                            <div class="border-1 border-solid uppercase p-2 mt-5">
                                Payment: <flux:badge color="lime">{{$payment_amount}}.00</flux:badge>
                            </div> 
                            <div class="mt-5">
                                <button type="button" x-show="step === 6" @click="$wire.pay()" wire:loading.attr="disabled" wire:target="payment" class="bg-green-600 text-white px-4 py-2">
                                    <span wire:loading.remove wire:target="payment">
                                        Pay Now
                                    </span>
                                    <span wire:loading.flex wire:target="payment" class="items-center gap-2">
                                        <svg class="h-4 w-4 animate-spin text-white" viewBox="0 0 24 24" fill="none">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                        </svg>
                                        <span>Submitting...</span>
                                    </span>              
                                </button> 
                            </div>
                        </div>
                        <div class="">
                            <img src="{{asset('images/payment-qrcode.jpeg')}}" alt="" style="width:200px">  
                        </div>                            
                    <div>
                </div>
                -->
                
                <div class="mt-6 flex justify-between">
                    <button type="button" x-show="step > 1" @click="$wire.prevStep()" class="bg-gray-500 text-white px-4 py-2">Back</button>
               
                    <button type="button" x-show="step < 5" @click="$wire.nextStep()" wire:loading.attr="disabled" wire:target="nextStep" class="bg-blue-600 text-white px-4 py-2 flex items-center gap-2 disabled:opacity-50">
                        <span wire:loading.remove wire:target="nextStep">Next</span>
                        <span wire:loading.flex wire:target="nextStep" class="items-center gap-2">
                            <svg class="h-4 w-4 animate-spin text-white" viewBox="0 0 24 24" fill="none">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                            </svg>
                            <span>Processing...</span>
                        </span>
                    </button>
                    
                    <button type="button" x-show="step === 5" @click="$wire.submit()" wire:loading.attr="disabled" wire:target="submit" class="bg-green-600 text-white px-4 py-2">
                        <span wire:loading.remove wire:target="submit">
                            Confirm & Next
                        </span>
                        <span wire:loading.flex wire:target="submit" class="items-center gap-2">
                            <svg class="h-4 w-4 animate-spin text-white" viewBox="0 0 24 24" fill="none">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                            </svg>
                            <span>Submitting...</span>
                        </span>              
                    </button>
                </div>
                       
            </form>
    </div>
    </div>
</div>
