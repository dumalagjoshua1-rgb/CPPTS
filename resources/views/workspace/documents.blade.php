<x-workspace header="Documents Center" :project="$project">
    <x-slot name="buttons">
        <button class="btn btn-primary" onclick="openUploadModal()">
            <span style="font-size: 1.1em; margin-right: 5px;">↑</span> Upload New File
        </button>
        <button class="btn btn-secondary" onclick="window.location.href='{{ route('workspace.documents.download-all', $project) }}'">Download All</button>
    </x-slot>

    <style>
        .document-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            border-bottom: 1px solid var(--card-bg);
            padding-bottom: 15px;
        }

        .document-header h2 {
            font-size: 1.5rem;
            color: var(--light-color);
        }

        .file-list {
            list-style: none;
            padding: 0;
        }

        .file-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: var(--card-bg);
            padding: 15px 20px;
            border-radius: 6px;
            margin-bottom: 10px;
            transition: background-color 0.2s, box-shadow 0.2s;
            cursor: pointer;
        }

        .file-item:hover {
            background-color: var(--task-bg);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }

        .file-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .file-icon {
            font-size: 1.5rem;
            color: var(--accent-color);
        }

        .file-name {
            font-weight: bold;
            font-size: 1rem;
        }

        .file-metadata {
            font-size: 0.85rem;
            opacity: 0.7;
            display: flex;
            gap: 15px;
        }

        .folder-list > .file-item {
            background-color: var(--task-bg);
            border-left: 5px solid var(--warning-color);
        }

        .folder-content {
            padding-left: 30px;
            margin-top: -5px;
            margin-bottom: 20px;
        }

        .folder-content .file-item {
            background-color: var(--primary-color);
            border-left: 3px solid var(--accent-color);
        }

        .file-tag {
            background-color: var(--accent-color);
            color: var(--light-color);
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 0.75rem;
            font-weight: bold;
        }
        
        /* Modal Styles */
        .modal {
            display: none; 
            position: fixed; 
            z-index: 2000; 
            left: 0; top: 0; width: 100%; height: 100%; 
            background-color: rgba(0,0,0,0.7);
        }
        .modal-content {
            background-color: var(--card-bg);
            margin: 10% auto;
            padding: 30px;
            border-radius: 8px;
            width: 500px;
            max-width: 90%;
        }
    </style>

    <div class="document-header">
        <h2>Project Files and Folders</h2>
        <div class="file-metadata">Total Files: <span id="totalFilesCount">0</span></div>
    </div>

    <ul class="file-list" id="fileListContainer">
        <!-- Files will be injected here -->
        <li style="text-align:center; padding:20px; opacity:0.7;">Loading files...</li>
    </ul>

    <!-- Upload Modal -->
    <div id="uploadModal" class="modal">
        <div class="modal-content">
            <div style="display:flex; justify-content:space-between; margin-bottom:20px; border-bottom:1px solid var(--primary-color); padding-bottom:10px;">
                <h3 style="color:var(--accent-color);">Upload New File</h3>
                <button onclick="closeUploadModal()" style="background:none; border:none; color:var(--light-color); font-size:1.5rem; cursor:pointer;">&times;</button>
            </div>
            
            <form onsubmit="handleUpload(event)">
                <label>File:</label>
                <input type="file" id="uploadFile" required style="padding: 10px; background: var(--primary-color); width: 100%;">
                
                <label>Folder Name (Optional):</label>
                <input type="text" id="uploadFolder" placeholder="e.g., Drawings, Contracts">

                <button type="submit" class="btn btn-add" style="width:100%; margin-top:20px;">Upload File</button>
            </form>
        </div>
    </div>

    <script>
        const documentsDataUrl = "{{ route('workspace.documents.data', $project) }}";
        const uploadUrl = "{{ route('workspace.documents.store', $project) }}";
        const downloadBaseUrl = "{{ url('/documents') }}";

        document.addEventListener('DOMContentLoaded', fetchDocuments);

        function fetchDocuments() {
            fetch(documentsDataUrl)
                .then(res => res.json())
                .then(data => {
                    renderDocuments(data);
                    document.getElementById('totalFilesCount').innerText = data.length;
                })
                .catch(err => console.error('Error fetching documents:', err));
        }

        function renderDocuments(documents) {
            const container = document.getElementById('fileListContainer');
            container.innerHTML = '';

            if (documents.length === 0) {
                container.innerHTML = '<li style="text-align:center; padding:20px; opacity:0.7;">No files uploaded yet.</li>';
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
                
                const folderItem = document.createElement('li');
                folderItem.className = 'file-item folder-list';
                folderItem.onclick = () => toggleFolder(folderId);
                folderItem.innerHTML = `
                    <div class="file-info">
                        <span class="file-icon" style="color: var(--warning-color);">📁</span>
                        <span class="file-name">${folderName}</span>
                    </div>
                    <div class="file-metadata">
                        <span style="color: var(--warning-color);">${files.length} Files</span>
                    </div>
                `;
                container.appendChild(folderItem);

                const folderContent = document.createElement('div');
                folderContent.id = folderId;
                folderContent.className = 'folder-content';
                folderContent.style.display = 'none';

                files.forEach(file => {
                    folderContent.appendChild(createFileElement(file));
                });
                container.appendChild(folderContent);
            }

            // Render Root Files
            rootFiles.forEach(file => {
                container.appendChild(createFileElement(file));
            });
        }

        function createFileElement(file) {
            const li = document.createElement('li');
            li.className = 'file-item';
            
            // Format size
            const size = (file.file_size / 1024).toFixed(2) + ' KB'; // Simplified
            
            li.innerHTML = `
                <div class="file-info">
                    <span class="file-icon">📄</span>
                    <span class="file-name">${file.name}</span>
                </div>
                <div class="file-metadata">
                    <span>${size}</span>
                    <span>${new Date(file.created_at).toLocaleDateString()}</span>
                    <button class="btn btn-primary" style="padding: 2px 8px; font-size: 0.8rem;" onclick="downloadFile('${file.id}', '${file.name}')">Download</button>
                    <button class="btn btn-secondary" style="padding: 2px 8px; font-size: 0.8rem; color: var(--danger-color);" onclick="deleteFile('${file.id}')">Delete</button>
                </div>
            `;
            return li;
        }

        function toggleFolder(folderId) {
            const folderContent = document.getElementById(folderId);
            if (folderContent.style.display === 'none' || folderContent.style.display === '') {
                folderContent.style.display = 'block';
            } else {
                folderContent.style.display = 'none';
            }
        }

        // Modal Logic
        const modal = document.getElementById('uploadModal');
        function openUploadModal() { modal.style.display = 'block'; }
        function closeUploadModal() { modal.style.display = 'none'; }
        window.onclick = function(e) { if(e.target === modal) closeUploadModal(); }

        function handleUpload(e) {
            e.preventDefault();
            
            const fileInput = document.getElementById('uploadFile');
            const folderInput = document.getElementById('uploadFolder');
            
            if (fileInput.files.length === 0) return;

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
            .then(res => {
                if(!res.ok) throw new Error('Upload failed');
                return res.json();
            })
            .then(() => {
                alert('File uploaded successfully!');
                closeUploadModal();
                fetchDocuments();
                e.target.reset();
            })
            .catch(err => {
                console.error(err);
                alert('Error uploading file.');
            });
        }

        function downloadFile(id, name) {
            // Trigger download via URL
            window.location.href = `${downloadBaseUrl}/${id}/download`;
        }
        
        function deleteFile(id) {
            if(!confirm('Are you sure you want to delete this file?')) return;
            // Similar delete logic as budget
             fetch(`${downloadBaseUrl}/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(res => { if(!res.ok) throw new Error('Delete failed'); return res.json(); })
            .then(() => fetchDocuments())
            .catch(err => alert('Error deleting file.'));
        }
    </script>
</x-workspace>
