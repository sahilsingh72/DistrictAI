@extends('layouts.app')

@section('title', 'Training Photos')
@section('page-title', 'Upload | Training Photos')
@section('content')

    <div class="h-full p-6">

        {{-- Page Header --}}
        <div class="mb-6">
            <h2 class="text-2xl font-semibold text-gray-800">
                Upload Training Photo
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Upload training photo of District AI training programs
            </p>
        </div>


        {{-- Main Content Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 h-[calc(100%-80px)] flex flex-col">

            {{-- Card Header --}}
            <div class="px-6 py-4 border-b flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-700">
                    Training Photo Details
                </h3>

                {{-- Actions --}}
                <div class="flex items-center gap-2">
                    <a href="{{ route('training_evidence.viewtrainingphoto') }}">
                        <button class="px-4 py-2 text-sm bg-indigo-600 text-white rounded hover:bg-indigo-700">
                            <i class="fas fa-list"> </i> View Training Photos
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
                    <form method="POST" action="{{ route('training_evidence.storetrainingphoto') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            @if(Auth::user()->role_id == 3)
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

                                    <select name="district" id="district" required class="w-full rounded-md border-gray-300 shadow-sm
                                                                focus:ring-indigo-500 focus:border-indigo-500 p-2">
                                        <option value="">Select District</option>

                                        @foreach($districts as $dist)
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

                                <input type="date" id="training_date" name="training_date" readonly class="w-full rounded-md border-gray-300 bg-gray-100 shadow-sm
                                                cursor-not-allowed p-2">
                            </div>


                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Upload Training Photo <span class="text-red-500">*</span>
                                </label>

                                <div id="dropzone" class="relative flex flex-col items-center justify-center
                                        border-2 border-dashed border-gray-300 rounded-lg
                                        p-8 text-center cursor-pointer
                                        bg-gray-50 hover:bg-indigo-50
                                        hover:border-indigo-400 transition">

                                    <div id="dropzonePlaceholder">
                                        <i class="fas fa-cloud-upload-alt text-3xl text-indigo-500 mb-2"></i>

                                        <p class="text-sm text-gray-700">
                                            <strong>Drag & drop</strong> your training photo here
                                        </p>
                                        <p class="text-xs text-gray-500 mt-1">
                                            or click to browse (Image files, Max 100MB)
                                        </p>
                                    </div>

                                    {{-- Hidden File Input --}}
                                    <input type="file"
                                        id="training_photo_file"
                                        name="training_photo_file[]"
                                        multiple
                                        required
                                        accept="image/*"
                                        class="hidden">

                                    {{-- File Name --}}
                                    <p id="fileName" class="mt-3 text-sm text-green-600 hidden"></p>

                                    {{-- Preview Area (INSIDE dropzone) --}}
                                    <div id="previewContainer" class="hidden w-full mt-4"></div>

                                    {{-- Clear Button --}}
                                    <button type="button" id="clearFile" class="absolute top-2 right-2 hidden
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
                            <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-md
                                               hover:bg-green-700 transition">
                                <i class="fas fa-upload mr-1"></i>
                                Submit Training Photo
                            </button>

                            {{-- <button type="button" id="resetForm"
                                class="text-sm bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md">
                                Cancel
                            </button> --}}
                        </div>

                    </form>

                </div>
            </div>

        </div>

    </div>
@endsection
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
    //for fetching training date based on district selection and for role 3 auto fetching on page load
    document.addEventListener('DOMContentLoaded', function () {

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
            districtSelect.addEventListener('change', function () {
                loadTrainingDate(this.value);
            });
        }

        // Role 3 case – auto load on page load
        @if(Auth::user()->role_id == 3 && $district)
            loadTrainingDate('{{ $district->DSM_DSCD }}');
        @endif
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const dropzone = document.getElementById('dropzone');
    const fileInput = document.getElementById('training_photo_file');
    const fileNameDisplay = document.getElementById('fileName');
    const placeholder = document.getElementById('dropzonePlaceholder');
    const previewContainer = document.getElementById('previewContainer');
    const clearBtn = document.getElementById('clearFile');

    const maxSize = 100 * 1024 * 1024; // 100MB
    const maxFiles = 5;

    let selectedFiles = [];

    function updateInputFiles() {
        const dataTransfer = new DataTransfer();
        selectedFiles.forEach(file => dataTransfer.items.add(file));
        fileInput.files = dataTransfer.files;
    }

    function renderPreview() {
        previewContainer.innerHTML = '';

        selectedFiles.forEach((file, index) => {

            const wrapper = document.createElement('div');
            wrapper.className = "relative inline-block m-2";

            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.className = "w-32 h-32 object-cover rounded border";

            const removeBtn = document.createElement('button');
            removeBtn.innerHTML = "✕";
            removeBtn.className = "absolute top-1 right-1 bg-red-600 text-white text-xs px-1 rounded";
            removeBtn.onclick = function (e) {
                e.stopPropagation();
                selectedFiles.splice(index, 1);
                updateInputFiles();
                renderPreview();
            };

            wrapper.appendChild(img);
            wrapper.appendChild(removeBtn);
            previewContainer.appendChild(wrapper);
        });

        if (selectedFiles.length > 0) {
            fileNameDisplay.textContent = `${selectedFiles.length} image(s) selected`;
            fileNameDisplay.classList.remove('hidden');
            placeholder.classList.add('hidden');
            previewContainer.classList.remove('hidden');
            clearBtn.classList.remove('hidden');
        } else {
            resetAll();
        }
    }

    function handleFiles(files) {

        for (let file of files) {

            if (!file.type.startsWith('image/')) {
                alert('Only image files are allowed.');
                return;
            }

            if (file.size > maxSize) {
                alert('Each image must not exceed 100MB.');
                return;
            }

            if (selectedFiles.length >= maxFiles) {
                alert('Maximum 5 images allowed.');
                return;
            }

            selectedFiles.push(file);
        }

        updateInputFiles();
        renderPreview();
    }

    function resetAll() {
        selectedFiles = [];
        fileInput.value = '';
        previewContainer.innerHTML = '';
        fileNameDisplay.classList.add('hidden');
        placeholder.classList.remove('hidden');
        previewContainer.classList.add('hidden');
        clearBtn.classList.add('hidden');
    }

    dropzone.addEventListener('click', () => fileInput.click());

    fileInput.addEventListener('change', () => {
        handleFiles(fileInput.files);
    });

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
        handleFiles(e.dataTransfer.files);
    });

    clearBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        resetAll();
    });

});
</script>