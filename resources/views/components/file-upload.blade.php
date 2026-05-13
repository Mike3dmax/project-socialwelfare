@props(['name' => 'file', 'accept' => '', 'multiple' => false, 'maxSize' => 10240, 'label' => 'Upload File'])

<div
    x-data="{
        isDragging: false,
        files: [],
        uploading: false,
        progress: 0,
        previews: [],
        addFiles(fileList) {
            for (let f of fileList) {
                if (f.size > {{ $maxSize }} * 1024) { alert('File too large. Max {{ $maxSize }}KB.'); continue; }
                this.files.push(f);
                if (f.type.startsWith('image/')) {
                    let reader = new FileReader();
                    reader.onload = (e) => this.previews.push(e.target.result);
                    reader.readAsDataURL(f);
                } else {
                    this.previews.push(null);
                }
            }
        },
        removeFile(index) {
            this.files.splice(index, 1);
            this.previews.splice(index, 1);
        },
        reset() { this.files = []; this.previews = []; this.progress = 0; this.uploading = false; }
    }"
    class="w-full"
>
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">{{ $label }}</label>
    <div
        @dragover.prevent="isDragging = true"
        @dragleave.prevent="isDragging = false"
        @drop.prevent="isDragging = false; addFiles($event.dataTransfer.files)"
        :class="{ 'border-welfare-blue bg-blue-50 dark:bg-blue-900/20': isDragging, 'border-gray-300 dark:border-gray-600': !isDragging }"
        class="relative flex flex-col items-center justify-center w-full px-4 py-6 border-2 border-dashed rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors"
    >
        <template x-if="files.length === 0">
            <div class="flex flex-col items-center gap-2">
                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                <p class="text-sm text-gray-500 dark:text-gray-400"><span class="font-semibold text-welfare-blue">Click to upload</span> or drag and drop</p>
                <p class="text-xs text-gray-400 dark:text-gray-500">Max file size: {{ $maxSize }}KB</p>
            </div>
        </template>
        <template x-if="files.length > 0">
            <div class="w-full space-y-2">
                <template x-for="(file, index) in files" :key="index">
                    <div class="flex items-center gap-3 p-2 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <template x-if="previews[index]">
                            <img :src="previews[index]" class="w-10 h-10 rounded object-cover" alt="Preview">
                        </template>
                        <template x-if="!previews[index]">
                            <div class="w-10 h-10 rounded bg-gray-200 dark:bg-gray-600 flex items-center justify-center">
                                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                        </template>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-700 dark:text-gray-300 truncate" x-text="file.name"></p>
                            <p class="text-xs text-gray-500" x-text="(file.size / 1024).toFixed(1) + ' KB'"></p>
                        </div>
                        <button @click="removeFile(index)" type="button" class="p-1 text-red-500 hover:text-red-700 hover:bg-red-50 dark:hover:bg-red-900/30 rounded transition-colors" aria-label="Remove file">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </template>
            </div>
        </template>
        <input type="file" name="{{ $name }}" @if($multiple) multiple @endif accept="{{ $accept }}" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" @change="addFiles($event.target.files)">
    </div>
    <template x-if="uploading">
        <div class="mt-3">
            <div class="flex items-center justify-between text-sm text-gray-600 dark:text-gray-400 mb-1">
                <span>Uploading...</span>
                <span x-text="progress + '%'"></span>
            </div>
            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                <div class="bg-welfare-blue rounded-full h-2 transition-all duration-300" :style="'width: ' + progress + '%'"></div>
            </div>
        </div>
    </template>
</div>
