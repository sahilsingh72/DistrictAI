@extends('layouts.app')

@section('title', 'Training Completion Certificate')
@section('page-title', 'Upload | Training Completion Certificate')
@section('content')

    <div class="h-full p-6">

        {{-- Page Header --}}
        <div class="mb-6">
            <h2 class="text-2xl font-semibold text-gray-800">
                Upload Training Completion Certificate
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Upload training completion certificates of District AI training programs
            </p>
        </div>


        {{-- Main Content Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 h-[calc(100%-80px)] flex flex-col">

            {{-- Card Header --}}
            <div class="px-6 py-4 border-b flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-700">
                    Training Completion Certificate Details
                </h3>

                {{-- Actions --}}
                <div class="flex items-center gap-2">
                    <a href="{{ route('training_evidence.viewtrainingcompletion') }}">
                        <button class="px-4 py-2 text-sm bg-indigo-600 text-white rounded hover:bg-indigo-700">
                            <i class="fas fa-list"> </i> View Completion Certificates
                        </button>
                    </a>
                </div>
            </div>

            {{-- Scrollable Content Area --}}
            <div class="flex-1 overflow-y-auto p-6">
                {{-- Flash Messages --}}
                @if (session('success'))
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

                @if (session('error'))
                    <div class="mb-4 rounded-md bg-red-50 border border-red-200 p-4 text-red-800">
                        <div class="flex items-center justify-between">
                            <div>
                                <strong class="font-semibold">Error:</strong>
                                {{ session('error') }}
                            </div>
                            <button onclick="this.parentElement.parentElement.remove()"
                                class="text-red-600 hover:text-red-800">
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
                    <form method="POST" action="{{ route('training_evidence.storetrainingcompletion') }}"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            @if (Auth::user()->role_id == 3)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        District
                                    </label>

                                    <input type="text" value="{{ $district->DSM_DSNM ?? 'N/A' }}" disabled
                                        class="w-full rounded-md border-gray-300 bg-gray-100 shadow-sm cursor-not-allowed p-2">

                                    <input type="hidden" name="district" value="{{ $district->DSM_DSCD ?? '' }}">
                                </div>
                            @else
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        District <span class="text-red-500">*</span>
                                    </label>

                                    <select name="district" id="district" required
                                        class="w-full rounded-md border-gray-300 shadow-sm
                                                                focus:ring-indigo-500 focus:border-indigo-500 p-2">
                                        <option value="">Select District</option>

                                        @foreach ($districts as $dist)
                                            <option value="{{ $dist->DSM_DSCD }}">
                                                {{ $dist->DSM_DSNM }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Training Date <span class="text-red-500">*</span>
                                </label>

                                <input type="date" id="training_date" name="training_date" readonly
                                    class="w-full rounded-md border-gray-300 bg-gray-100 shadow-sm
                                                cursor-not-allowed p-2">
                            </div>


                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Upload Training Completion Certificate File <span class="text-red-500">*</span>
                                </label>

                                <div id="dropzone"
                                    class="relative flex flex-col items-center justify-center
                                        border-2 border-dashed border-gray-300 rounded-lg
                                        p-8 text-center cursor-pointer
                                        bg-gray-50 hover:bg-indigo-50
                                        hover:border-indigo-400 transition">

                                    <div id="dropzonePlaceholder">
                                        <i class="fas fa-cloud-upload-alt text-3xl text-indigo-500 mb-2"></i>

                                        <p class="text-sm text-gray-700">
                                            <strong>Drag & drop</strong> your file here
                                        </p>
                                        <p class="text-xs text-gray-500 mt-1">
                                            or click to browse (PDF, Max 5MB)
                                        </p>
                                    </div>

                                    {{-- Hidden File Input --}}
                                    <input type="file" id="trainingcompletion_file" name="trainingcompletion_file"
                                        required accept="application/pdf,.pdf" class="hidden">

                                    {{-- File Name --}}
                                    <p id="fileName" class="mt-3 text-sm text-green-600 hidden"></p>

                                    {{-- Preview Area (INSIDE dropzone) --}}
                                    <div id="previewContainer" class="hidden w-full mt-4">

                                        {{-- PDF Preview --}}
                                        <iframe id="pdfPreview" class="w-full h-64 border rounded hidden"></iframe>
                                    </div>

                                    {{-- Clear Button --}}
                                    <button type="button" id="clearFile"
                                        class="absolute top-2 right-2 hidden
                                            text-xs bg-red-500 hover:bg-red-600
                                            text-white px-2 py-1 rounded">
                                        Clear
                                    </button>
                                </div>
                            </div>


                        </div>

                        {{-- Divider --}}
                        <div class="border-t my-8"></div>

                        {{-- Action Buttons --}}
                        <div class="flex items-center gap-4">
                            <button type="submit"
                                class="px-6 py-2 bg-green-600 text-white rounded-md
                                               hover:bg-green-700 transition">
                                <i class="fas fa-upload mr-1"></i>
                                Submit Training Completion Certificate
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>

    </div>
@endsection
<script>
    //for sucess and error message auto hide after 6 seconds
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(() => {
            document.querySelectorAll('.bg-green-50, .bg-red-50, .bg-yellow-50')
                .forEach(el => el.remove());
        }, 6000);
    });
</script>

<script>
    //for fetching training date based on district selection and for role 3 auto fetching on page load
    document.addEventListener('DOMContentLoaded', function() {

        const districtSelect = document.getElementById('district');
        const trainingDateInput = document.getElementById('training_date');

        function loadTrainingDate(districtCode) {
            if (!districtCode) {
                trainingDateInput.value = '';
                return;
            }

            fetch(`/district-training-date/${districtCode}`)
                .then(response => response.json())
                .then(data => {
                    trainingDateInput.value = data.training_date ?? '';
                })
                .catch(() => {
                    trainingDateInput.value = '';
                });
        }

        // Admin case – load on change
        if (districtSelect) {
            districtSelect.addEventListener('change', function() {
                loadTrainingDate(this.value);
            });
        }

        // Role 3 case – auto load on page load
        @if (Auth::user()->role_id == 3 && $district)
            loadTrainingDate('{{ $district->DSM_DSCD }}');
        @endif
    });
</script>
<script>
    //for resetting the form and clearing the file input and preview
    document.addEventListener('DOMContentLoaded', function() {

        const form = document.querySelector('form');
        const districtSelect = document.getElementById('district');
        const trainingDateInput = document.getElementById('training_date');

        resetBtn.addEventListener('click', function() {

            // Reset entire form
            form.reset();

            // Clear training date explicitly (readonly field)
            trainingDateInput.value = '';

            // Admin case – reset district dropdown
            if (districtSelect) {
                districtSelect.selectedIndex = 0;
            }

            // Clear file input manually
            const fileInput = form.querySelector('input[type="file"]');
            if (fileInput) {
                fileInput.value = '';
            }

            // Role 3 case – reload training date
            @if (Auth::user()->role_id == 3 && $district)
                loadTrainingDate('{{ $district->DSM_DSCD }}');
            @endif
        });
    });
</script>
<script>
    //for handling the drag-and-drop file upload, validation, preview, and clear functionality
    document.addEventListener('DOMContentLoaded', function() {

        const dropzone = document.getElementById('dropzone');
        const fileInput = document.getElementById('trainingcompletion_file');
        const fileNameDisplay = document.getElementById('fileName');
        const placeholder = document.getElementById('dropzonePlaceholder');

        const previewContainer = document.getElementById('previewContainer');
        const pdfPreview = document.getElementById('pdfPreview');
        const clearBtn = document.getElementById('clearFile');

        const maxSize = 5 * 1024 * 1024; // 5MB

        function resetAll() {
            fileInput.value = '';
            fileNameDisplay.textContent = '';
            fileNameDisplay.classList.add('hidden');

            pdfPreview.src = '';
            pdfPreview.classList.add('hidden');
            previewContainer.classList.add('hidden');

            placeholder.classList.remove('hidden');
            clearBtn.classList.add('hidden');
        }

        function showFile(file) {

            if (file.type !== 'application/pdf') {
                alert('Only PDF files are allowed.');
                resetAll();
                return;
            }

            if (file.size > maxSize) {
                alert('PDF file size must not exceed 5MB.');
                resetAll();
                return;
            }

            fileNameDisplay.textContent = `Selected file: ${file.name}`;
            fileNameDisplay.classList.remove('hidden');

            placeholder.classList.add('hidden');
            previewContainer.classList.remove('hidden');
            clearBtn.classList.remove('hidden');

            //  PDF preview
            pdfPreview.src = URL.createObjectURL(file);
            pdfPreview.classList.remove('hidden');
        }

        // Click → open file dialog
        dropzone.addEventListener('click', () => fileInput.click());

        // Select via dialog
        fileInput.addEventListener('change', () => {
            if (fileInput.files.length) {
                showFile(fileInput.files[0]);
            }
        });

        // Drag events
        dropzone.addEventListener('dragover', e => {
            e.preventDefault();
            dropzone.classList.add('border-indigo-500', 'bg-indigo-50');
        });

        dropzone.addEventListener('dragleave', () => {
            dropzone.classList.remove('border-indigo-500', 'bg-indigo-50');
        });

        dropzone.addEventListener('drop', e => {
            e.preventDefault();
            dropzone.classList.remove('border-indigo-500', 'bg-indigo-50');

            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                showFile(e.dataTransfer.files[0]);
            }
        });

        // Clear button
        clearBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            resetAll();
        })

    });
</script>
