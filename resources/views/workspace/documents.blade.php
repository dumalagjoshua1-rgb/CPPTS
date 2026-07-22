<x-workspace header="Documents Center" :project="$project">
    <x-slot name="buttons">
        @if($project->status !== 'archived')
        <button onclick="openUploadModal()"
            class="inline-flex items-center gap-2 px-4 py-2 text-sm font-bold text-white bg-cppts-blue rounded-xl hover:bg-blue-800 transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-cppts-blue focus:ring-offset-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
            </svg>
            Upload File
        </button>
        @endif
        <button onclick="window.location.href='{{ route('workspace.documents.download-all', $project) }}'"
            class="inline-flex items-center gap-2 px-4 py-2 text-sm font-bold text-gray-700 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-200 focus:ring-offset-2 transition-colors shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
            </svg>
            Download All
        </button>
    </x-slot>

    <div class="p-4 sm:p-6 md:p-8 max-w-7xl mx-auto w-full">
        <!-- Hero Section -->
        <div class="mb-6 relative rounded-2xl sm:rounded-3xl overflow-hidden bg-cppts-blue text-white shadow-lg">
            <div
                class="absolute inset-0 opacity-10 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-white to-transparent">
            </div>
            <div class="relative p-5 sm:p-8 md:p-10 flex flex-row items-center justify-between gap-4">
                <div class="min-w-0">
                    <h2 class="text-xl sm:text-3xl font-black tracking-tight mb-1">Project Documents</h2>
                    <p class="text-blue-100 text-xs sm:text-sm max-w-xl hidden sm:block">Store, organize, and manage all your project files, blueprints, and contracts in one secure place.</p>
                </div>
                <!-- Stats -->
                <div class="flex items-center gap-3 sm:gap-6 bg-white/10 px-4 py-3 sm:p-5 rounded-xl sm:rounded-2xl backdrop-blur-sm border border-white/20 flex-shrink-0">
                    <div class="text-center">
                        <div class="text-2xl sm:text-4xl font-black mb-0.5" id="totalFilesCount">0</div>
                        <div class="text-[10px] sm:text-xs font-bold text-blue-200 uppercase tracking-widest">Files</div>
                    </div>
                    <div class="hidden sm:block h-10 w-px bg-white/20"></div>
                    <div class="hidden sm:flex p-3 bg-white/20 rounded-xl">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div id="fileListContainer" class="space-y-4">
            <!-- Loading State -->
            <div
                class="py-16 px-6 text-center bg-white rounded-3xl border border-gray-100 border-dashed shadow-sm flex flex-col items-center justify-center">
                <svg class="animate-spin w-8 h-8 text-cppts-blue mb-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                </svg>
                <p class="text-sm font-bold text-gray-500">Loading files...</p>
            </div>
        </div>
    </div>

    <!-- Upload Modal -->
    <div id="uploadModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;"
        aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity" onclick="closeUploadModal()">
        </div>
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0 pointer-events-none">
            <div
                class="relative pointer-events-auto transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-white/20">
                <div class="bg-white px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="text-xl font-bold text-gray-900">Upload New File</h3>
                    <button onclick="closeUploadModal()" type="button"
                        class="text-gray-400 hover:text-gray-500 hover:bg-gray-100 rounded-full p-2 transition-colors focus:outline-none focus:ring-2 focus:ring-cppts-blue">
                        <span class="sr-only">Close</span>
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <form onsubmit="handleUpload(event)">
                    <div class="px-6 py-6 pb-4 bg-gray-50/50 space-y-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Select File <span
                                    class="text-red-500">*</span></label>
                            <input type="file" id="uploadFile" required
                                class="block w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-blue-50 file:text-cppts-blue hover:file:bg-blue-100 transition-colors border border-gray-200 rounded-xl bg-white cursor-pointer focus:outline-none focus:ring-2 focus:ring-cppts-blue focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Folder Name <span
                                    class="text-gray-400 font-normal">(Optional)</span></label>
                            <input type="text" id="uploadFolder" placeholder="e.g., Drawings, Contracts"
                                class="w-full rounded-xl border-gray-300 shadow-sm focus:border-cppts-blue focus:ring focus:ring-cppts-blue/20 transition-all bg-white">
                        </div>
                    </div>
                    <div
                        class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-3 rounded-b-3xl">
                        <button type="button" onclick="closeUploadModal()"
                            class="inline-flex w-full justify-center rounded-xl bg-white px-4 py-2.5 text-sm font-bold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:w-auto transition-all focus:outline-none focus:ring-2 focus:ring-cppts-blue">Cancel</button>
                        <button type="submit" id="submitUploadBtn"
                            class="inline-flex w-full justify-center rounded-xl bg-cppts-blue px-6 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-blue-800 sm:w-auto transition-all focus:outline-none focus:ring-2 focus:ring-cppts-blue focus:ring-offset-2">Upload
                            File</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const documentsDataUrl = "{{ route('workspace.documents.data', $project) }}";
        const uploadUrl = "{{ route('workspace.documents.store', $project) }}";
        const toggleLockUrl = "{{ route('workspace.documents.toggle-folder-lock', $project) }}";
        const downloadBaseUrl = "{{ url('/documents') }}";
        
        let folderSettings = [];

        document.addEventListener('DOMContentLoaded', fetchDocuments);

        function fetchDocuments() {
            fetch(documentsDataUrl)
                .then(res => res.json())
                .then(data => {
                    folderSettings = data.folderSettings;
                    renderDocuments(data.documents);
                    document.getElementById('totalFilesCount').innerText = data.documents.length;
                })
                .catch(err => console.error('Error fetching documents:', err));
        }

        function renderDocuments(documents) {
            const container = document.getElementById('fileListContainer');
            container.innerHTML = '';

            if (documents.length === 0) {
                container.innerHTML = `
                <div class="py-16 px-6 text-center bg-white rounded-3xl border border-gray-100 border-dashed shadow-sm flex flex-col items-center justify-center">
                    <div class="h-20 w-20 bg-gray-50 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-1">No files yet</h3>
                    <p class="text-gray-500 max-w-sm">Upload your first document to start organizing project files.</p>
                </div>
                `;
                return;
            }

            // Group by folder
            const folders = {};
            const rootFiles = [];

            documents.forEach(doc => {
                if (doc.folder) {
                    if (!folders[doc.folder]) folders[doc.folder] = [];
                    folders[doc.folder].push(doc);
                } else {
                    rootFiles.push(doc);
                }
            });

            // Render Folders
            for (const [folderName, files] of Object.entries(folders)) {
                const folderId = 'folder-' + folderName.replace(/[^a-zA-Z0-9]/g, '');
                const setting = folderSettings.find(s => s.folder_name === folderName);
                const isLocked = setting ? setting.is_locked : false;

                const folderItem = document.createElement('div');
                folderItem.className = `bg-white rounded-2xl shadow-sm border ${isLocked ? 'border-red-100 bg-red-50/10' : 'border-gray-100'} overflow-hidden mb-5 hover:border-blue-200 transition-colors duration-300`;
                folderItem.innerHTML = `
                    <div class="flex items-center justify-between p-3 sm:p-5 bg-white cursor-pointer group" onclick="toggleFolder('${folderId}', this)">
                        <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                            <div class="p-2 sm:p-3 ${isLocked ? 'bg-red-50 text-red-500' : 'bg-blue-50 text-cppts-blue'} group-hover:bg-cppts-blue group-hover:text-white transition-colors rounded-xl flex-shrink-0">
                                <svg class="w-5 h-5 sm:w-7 sm:h-7" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 6a2 2 0 012-2h5l2 2h5a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"></path>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <h3 class="font-bold text-base sm:text-xl text-gray-900 leading-tight truncate">${folderName}</h3>
                                    ${isLocked ? '<span class="text-red-500 flex-shrink-0"><svg class="w-4 h-4 sm:w-5 sm:h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg></span>' : ''}
                                </div>
                                <p class="text-xs sm:text-sm font-medium text-gray-500 mt-0.5">${files.length} items ${isLocked ? '• <span class="text-red-500 font-bold">Locked</span>' : ''}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 sm:gap-4 flex-shrink-0" onclick="event.stopPropagation()">
                            @if(auth()->id() === $project->user_id || (isset($membership) && $membership->role === 'Admin'))
                            <button onclick="toggleFolderLock('${folderName}', ${!isLocked})" 
                                class="px-2 sm:px-3 py-1 sm:py-1.5 rounded-lg text-[10px] sm:text-xs font-bold transition-all ${isLocked ? 'bg-green-50 text-green-600 hover:bg-green-600 hover:text-white' : 'bg-red-50 text-red-600 hover:bg-red-600 hover:text-white'}">
                                ${isLocked ? 'Unlock' : 'Lock'}
                            </button>
                            @endif
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 text-gray-400 group-hover:text-cppts-blue transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                `;
                container.appendChild(folderItem);

                const folderContent = document.createElement('div');
                folderContent.id = folderId;
                folderContent.className = 'border-t border-gray-100 bg-gray-50/30 p-4 space-y-3';
                folderContent.style.display = 'none';

                files.forEach(file => {
                    folderContent.appendChild(createFileElement(file, true, isLocked));
                });
                folderItem.appendChild(folderContent);
            }

            // Render Root Files
            if (rootFiles.length > 0) {
                const rootContainer = document.createElement('div');
                rootContainer.className = 'space-y-3 mt-6';
                rootFiles.forEach(file => {
                    rootContainer.appendChild(createFileElement(file, false));
                });
                container.appendChild(rootContainer);
            }
        }

        function createFileElement(file, isNested = false, isFolderLocked = false) {
            const div = document.createElement('div');
            // Template literal styling for nested files
            const className = isNested
                ? `flex flex-col sm:flex-row sm:items-center justify-between p-3 sm:p-4 bg-white hover:-translate-y-0.5 hover:shadow hover:border-blue-200 rounded-xl border border-gray-100 transition-all duration-300 group gap-3 sm:gap-4 ml-2 sm:ml-6 ${isFolderLocked ? 'opacity-75 grayscale-[0.5]' : ''}`
                : 'flex flex-col sm:flex-row sm:items-center justify-between p-3 sm:p-5 bg-white hover:-translate-y-1 hover:shadow-lg rounded-2xl border border-gray-100 transition-all duration-300 group gap-3 sm:gap-4 mb-3 sm:mb-4';
            div.className = className;

            const size = (file.file_size / 1024).toFixed(2) + ' KB';
            const date = new Date(file.created_at).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });

            div.innerHTML = `
                <div class="flex items-center gap-3 sm:gap-5 min-w-0 flex-1">
                    <div class="p-2 sm:p-3 bg-blue-50 text-cppts-blue group-hover:bg-cppts-blue group-hover:text-white rounded-xl flex-shrink-0 transition-colors duration-300">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <h4 class="font-black text-gray-900 truncate text-sm sm:text-base leading-tight group-hover:text-cppts-blue transition-colors">${file.name}</h4>
                        <div class="flex items-center gap-2 sm:gap-4 mt-1 text-[10px] sm:text-xs font-bold text-gray-500">
                            <span>${size}</span>
                            <span class="hidden sm:inline-flex items-center gap-1.5">${date}</span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    ${!isFolderLocked ? `
                    <button onclick="downloadFile('${file.id}', '${file.name}')" class="p-2 sm:p-2.5 bg-blue-50 text-cppts-blue hover:bg-cppts-blue hover:text-white rounded-xl transition-colors focus:outline-none focus:ring-2 focus:ring-cppts-blue shadow-sm" title="Download">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    </button>
                    ` : `
                    <span class="p-2 sm:p-2.5 bg-gray-100 text-gray-400 rounded-xl cursor-not-allowed" title="Folder Locked">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </span>
                    `}
                    ${'{{ $project->status }}' !== 'archived' && !isFolderLocked ? `
                    <button onclick="deleteFile('${file.id}')" class="p-2 sm:p-2.5 bg-red-50 text-red-500 hover:bg-red-500 hover:text-white rounded-xl transition-colors focus:outline-none focus:ring-2 focus:ring-red-500 shadow-sm" title="Delete">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                    ` : ''}
                </div>
            `;
            return div;
        }

        function toggleFolder(folderId, triggerElement) {
            const folderContent = document.getElementById(folderId);
            const icon = triggerElement.querySelector('svg:last-child');
            if (folderContent.style.display === 'none' || folderContent.style.display === '') {
                folderContent.style.display = 'block';
                icon.classList.add('rotate-180');
            } else {
                folderContent.style.display = 'none';
                icon.classList.remove('rotate-180');
            }
        }

        // Modal Logic
        const modal = document.getElementById('uploadModal');
        function openUploadModal() { modal.style.display = 'block'; }
        function closeUploadModal() { modal.style.display = 'none'; }

        function handleUpload(e) {
            e.preventDefault();

            const fileInput = document.getElementById('uploadFile');
            const folderInput = document.getElementById('uploadFolder');
            const submitBtn = document.getElementById('submitUploadBtn');

            if (fileInput.files.length === 0) return;

            submitBtn.disabled = true;
            submitBtn.innerText = 'Uploading...';

            const formData = new FormData();
            formData.append('file', fileInput.files[0]);
            formData.append('folder', folderInput.value);

            fetch(uploadUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            })
                .then(async res => {
                    if (!res.ok) {
                        const errorData = await res.json().catch(() => ({}));
                        throw new Error(errorData.message || 'Upload failed');
                    }
                    return res.json();
                })
                .then(() => {
                    closeUploadModal();
                    fetchDocuments();
                    e.target.reset();
                })
                .catch(err => {
                    console.error(err);
                    SysAlert(err.message || 'Error uploading file.', 'Error', 'danger');
                })
                .finally(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerText = 'Upload File';
                });
        }

        function downloadFile(id, name) {
            // Trigger download via URL
            window.location.href = `${downloadBaseUrl}/${id}/download`;
        }

        function deleteFile(id) {
            SysConfirm('Are you sure you want to delete this file?', () => {
                fetch(`${downloadBaseUrl}/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                    .then(res => { if (!res.ok) throw new Error('Delete failed'); return res.json(); })
                    .then(() => {
                        SysAlert('File deleted successfully.', 'Success', 'success');
                        fetchDocuments();
                    })
                    .catch(err => SysAlert('Error deleting file.', 'Error', 'danger'));
            }, 'Delete File', 'danger', 'Delete');
        }
        function toggleFolderLock(folder, lock) {
            SysConfirm(`Are you sure you want to ${lock ? 'lock' : 'unlock'} the folder "${folder}"?`, () => {
                fetch(toggleLockUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ folder, lock })
                })
                .then(res => res.json())
                .then(data => {
                    SysAlert(data.message, 'Success', 'success');
                    fetchDocuments();
                })
                .catch(err => SysAlert('Error toggling folder lock.', 'Error', 'danger'));
            }, `${lock ? 'Lock' : 'Unlock'} Folder`, lock ? 'danger' : 'success', lock ? 'Lock' : 'Unlock');
        }
    </script>
</x-workspace>