@extends('layouts.app')

@section('title', 'Coordinator')
@section('page-title', 'Add | Coordinator')
@section('content')

    <div class="max-w-8xl mx-auto p-6">

        {{-- Page Header --}}
        <div class="mb-6">
            <h2 class="text-2xl font-semibold text-gray-800">
                Add Coordinator
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Add new coordinator details for District AI training programs
            </p>
        </div>


        {{-- Main Content Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 flex flex-col">

            {{-- Card Header --}}
            <div class="px-6 py-4 border-b flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-700">
                    Coordinator Details
                </h3>

                {{-- Actions --}}
                <div class="flex items-center gap-2">
                    <a href="{{ route('coordinator.view') }}">
                        <button class="px-4 py-2 text-sm bg-indigo-600 text-white rounded hover:bg-indigo-700">
                            <i class="fas fa-list"> </i> View Coordinators
                        </button>
                    </a>
                </div>
            </div>

            {{-- Scrollable Content Area --}}
            <div class="flex-1 overflow-y-auto p-6">
                {{-- Flash Messages --}}
                @if(session('success'))
                    <div class="mb-4 rounded-md bg-green-50 border border-green-200 p-4 text-green-800">
                        <div class="flex items-center justify-between">
                            <div>
                                <strong class="font-semibold">Success:</strong>
                                {{ session('success') }}
                            </div>
                            <button onclick="this.parentElement.parentElement.remove()"
                                class="text-green-600 hover:text-green-800">
                                ✕
                            </button>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 rounded-md bg-red-50 border border-red-200 p-4 text-red-800">
                        <div class="flex items-center justify-between">
                            <div>
                                <strong class="font-semibold">Error:</strong>
                                {{ session('error') }}
                            </div>
                            <button onclick="this.parentElement.parentElement.remove()" class="text-red-600 hover:text-red-800">
                                ✕
                            </button>
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-md bg-yellow-50 border border-yellow-200 p-4 text-yellow-800">
                        <strong class="font-semibold block mb-2">
                            Please fix the following issues:
                        </strong>
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif


                {{-- Actual page content --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-1 gap-6">
                    <form method="POST" action="{{ route('coordinator.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            {{-- Coordinator Name --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Coordinator Name
                                </label>
                                <input type="text" name="coordinator_name" placeholder="Enter full name (e.g. Rahul Kumar)"
                                    required
                                    class="w-full rounded-md border-gray-300 shadow-sm p-2 focus:ring-indigo-500 focus:border-indigo-500">
                            </div>

                            {{-- Email --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Email
                                </label>
                                <input type="email" name="email" placeholder="Enter email address" required
                                    class="w-full rounded-md border-gray-300 shadow-sm p-2">
                            </div>

                            {{-- Phone --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Phone
                                </label>
                                <input type="text" name="phone" placeholder="Enter 10-digit mobile number" maxlength="10"
                                    pattern="[6-9]{1}[0-9]{9}" required
                                    class="w-full rounded-md border-gray-300 shadow-sm p-2">
                            </div>

                            {{-- WhatsApp --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    WhatsApp Number
                                </label>
                                <input type="text" name="whatsapp_number" placeholder="Enter WhatsApp number (10 digits)"
                                    maxlength="10" pattern="[6-9]{1}[0-9]{9}" required
                                    class="w-full rounded-md border-gray-300 shadow-sm p-2">
                            </div>

                            {{-- District --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    District
                                </label>
                                <input type="text" value="{{ $district->DSM_DSNM ?? 'N/A' }}" disabled
                                    class="w-full rounded-md border-gray-300 bg-gray-100 shadow-sm cursor-not-allowed p-2">
                                <input type="hidden" name="dist_id" value="{{ $district->DSM_DSCD ?? '' }}">
                            </div>

                            {{-- Pincode --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Pincode
                                </label>
                                <input type="text" name="pincode" placeholder="Enter 6-digit pincode" maxlength="6"
                                    pattern="[0-9]{6}" required class="w-full rounded-md border-gray-300 shadow-sm p-2">
                            </div>

                            {{-- Address --}}
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Address
                                </label>
                                <textarea name="address" rows="3" placeholder="Enter complete residential address" required
                                    class="w-full rounded-md border-gray-300 shadow-sm p-2"></textarea>
                            </div>

                            {{-- Highest Qualification --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Highest Qualification
                                </label>
                                <select id="qualification" name="highest_qual" class="w-full rounded-md border-gray-300 shadow-sm p-2" required>
                                    <option value="" disabled selected>Select qualification</option>
                                    <option value="B-Tech">B-Tech</option>
                                    <option value="BCA">BCA</option>
                                    <option value="B.Sc (CS/IT)">B.Sc (CS/IT)</option>
                                    <option value="Other">Other (Equivalent)</option>
                                </select>
                                <div id="otherQualificationDiv" class="hidden">
                                    <input type="text" id="otherQualification"
                                        name="other_qualification"
                                        class="w-full border rounded p-2 mt-1 focus:ring focus:ring-green-200"
                                        placeholder="Specify your qualification">
                                </div>
                            </div>

                            {{-- Photo --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Photo (Max 5MB)
                                </label>
                                <input type="file" name="photo" accept="image/*" required
                                    class="w-full border rounded-md p-2">
                            </div>

                            {{-- CV --}}
                            {{-- <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    CV (PDF | Max 5MB)
                                </label>
                                <input type="file" name="cv" accept=".pdf" required class="w-full border rounded-md p-2">
                            </div> --}}

                            {{-- Education Certificates --}}
                            {{-- <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Education Certificates (PDF | Max 5MB)
                                </label>
                                <input type="file" name="education_certificates[]" accept=".pdf" multiple required
                                    class="w-full border rounded-md p-2">
                            </div> --}}

                            {{-- Aadhaar --}}
                            {{-- <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Aadhaar Card (PDF | Max 5MB)
                                </label>
                                <input type="file" name="aadhar_card" accept=".pdf" required class="w-full border rounded-md p-2">
                            </div> --}}

                        </div>


                        {{-- Divider --}}
                        <div class="border-t my-8"></div>

                        {{-- Action Buttons --}}
                        <div class="flex items-center gap-4">
                            <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-md
                                                       hover:bg-green-700 transition">
                                <i class="fas fa-user-plus mr-1"></i>
                                Save Coordinator
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>

    </div>
@endsection
<script>
document.addEventListener('DOMContentLoaded', function () {

    const qualificationSelect = document.getElementById('qualification');
    const otherDiv = document.getElementById('otherQualificationDiv');
    const otherInput = document.getElementById('otherQualification');

    qualificationSelect.addEventListener('change', function () {

        if (this.value === 'Other') {
            otherDiv.classList.remove('hidden');
            otherInput.setAttribute('required', 'required');
        } else {
            otherDiv.classList.add('hidden');
            otherInput.removeAttribute('required');
            otherInput.value = '';
        }

    });

});
</script>

<script>
    //for sucess and error message auto hide after 6 seconds
    document.addEventListener('DOMContentLoaded', function () {
        setTimeout(() => {
            document.querySelectorAll('.bg-green-50, .bg-red-50, .bg-yellow-50')
                .forEach(el => el.remove());
        }, 6000);
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const numberFields = document.querySelectorAll('input[name="phone"], input[name="whatsapp_number"], input[name="pincode"]');

        numberFields.forEach(field => {
            field.addEventListener('input', function () {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        });

    });
</script>