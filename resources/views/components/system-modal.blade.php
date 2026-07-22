<!-- System Modal Component (Rendered globally) -->
<div x-data="systemModal()" @sys-alert.window="showAlert($event.detail)"
    @sys-confirm.window="showConfirm($event.detail)" x-show="isOpen" class="relative" aria-labelledby="modal-title"
    role="dialog" aria-modal="true" style="display: none; z-index: 9999;">

    <!-- Backdrop -->
    <div x-show="isOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-gray-900/75 backdrop-blur-sm transition-opacity" style="z-index: 9998;"></div>

    <div class="fixed inset-0 w-screen overflow-y-auto" style="z-index: 9999;">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <!-- Modal Panel -->
            <div x-show="isOpen" @click.away="!isDoubleAuth && type !== 'confirm' && close()"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-gray-100">

                <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">

                        <!-- Icon Alert -->
                        <div x-show="type === 'alert' || type === 'confirm'"
                            class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full sm:mx-0 sm:h-10 sm:w-10"
                            :class="{
                                'bg-red-100': level === 'danger',
                                'bg-blue-100': level === 'info',
                                'bg-yellow-100': level === 'warning',
                                'bg-green-100': level === 'success'
                             }">
                            <!-- Danger Icon -->
                            <svg x-show="level === 'danger'" class="h-6 w-6 text-red-600" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <!-- Info Icon -->
                            <svg x-show="level === 'info'" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                            </svg>
                            <!-- Warning Icon -->
                            <svg x-show="level === 'warning'" class="h-6 w-6 text-yellow-600" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <!-- Success Icon -->
                            <svg x-show="level === 'success'" class="h-6 w-6 text-green-600" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>

                        <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left w-full">
                            <h3 class="text-lg font-bold leading-6 text-gray-900" id="modal-title" x-text="title"></h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500" x-html="message"></p>
                            </div>

                            <!-- Prompt Input -->
                            <div x-show="type === 'prompt'" class="mt-4">
                                <textarea x-model="userInput" @keyup.enter="confirmAction()"
                                    class="w-full rounded-xl border-gray-300 shadow-sm focus:border-cppts-blue focus:ring focus:ring-blue-200 sm:text-sm"
                                    rows="3" :placeholder="promptPlaceholder"></textarea>
                            </div>

                            <!-- Double Verification (Type Confirm confirmation string) -->
                            <div x-show="isDoubleAuth" class="mt-4 bg-gray-50 p-3 rounded-lg border border-gray-200">
                                <label class="block text-xs font-bold text-gray-700 mb-2 uppercase tracking-wide">Type
                                    "<span x-text="verificationString" class="text-red-600 user-select-all"></span>" to
                                    confirm:</label>
                                <input type="text" x-model="userInput" @keyup.enter="confirmAction()"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring focus:ring-red-200 sm:text-sm font-mono tracking-wider">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 gap-2">
                    <!-- Confirm/Action Button -->
                    <button x-show="type === 'confirm' || type === 'prompt'" type="button" @click="confirmAction()"
                        :disabled="isDoubleAuth && userInput !== verificationString"
                        class="inline-flex w-full justify-center rounded-xl px-4 py-2 text-sm font-bold text-white shadow-sm sm:w-auto transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed"
                        :class="{
                            'bg-red-600 hover:bg-red-700 focus:ring-red-500': level === 'danger',
                            'bg-cppts-blue hover:bg-blue-800 focus:ring-cppts-blue': level === 'info',
                            'bg-yellow-600 hover:bg-yellow-700 focus:ring-yellow-500': level === 'warning',
                            'bg-green-600 hover:bg-green-700 focus:ring-green-500': level === 'success'
                        }" x-text="confirmText">
                    </button>

                    <!-- Alert OK Button -->
                    <button x-show="type === 'alert'" type="button" @click="close()"
                        class="inline-flex w-full justify-center rounded-xl px-4 py-2 text-sm font-bold text-white shadow-sm sm:w-auto transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2"
                        :class="{
                            'bg-red-600 hover:bg-red-700 focus:ring-red-500': level === 'danger',
                            'bg-cppts-blue hover:bg-blue-800 focus:ring-cppts-blue': level === 'info',
                            'bg-yellow-600 hover:bg-yellow-700 focus:ring-yellow-500': level === 'warning',
                            'bg-green-600 hover:bg-green-700 focus:ring-green-500': level === 'success'
                        }">
                        OK
                    </button>

                    <!-- Cancel Button -->
                    <button x-show="type === 'confirm' || type === 'prompt'" type="button" @click="close()"
                        class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-4 py-2 text-sm font-bold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto focus:outline-none focus:ring-2 focus:ring-cppts-blue focus:ring-offset-2">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('systemModal', () => ({
            isOpen: false,
            type: 'alert', // 'alert', 'confirm', 'prompt'
            level: 'info', // 'info', 'warning', 'danger', 'success'
            title: '',
            message: '',
            confirmText: 'Confirm',
            promptPlaceholder: 'Enter details...',

            // Double Verification
            isDoubleAuth: false,
            verificationString: '',
            userInput: '',

            // Callback for confirm
            onConfirmCallback: null,

            showAlert({ message, title = 'Alert', level = 'info' }) {
                this.type = 'alert';
                this.title = title;
                this.message = message;
                this.level = level;
                this.isDoubleAuth = false;
                this.isOpen = true;
            },

            showConfirm({ message, title = 'Confirm', level = 'danger', confirmText = 'Confirm', isDoubleAuth = false, verificationString = 'DELETE', onConfirm }) {
                this.type = 'confirm';
                this.title = title;
                this.message = message;
                this.level = level;
                this.confirmText = confirmText;
                this.isDoubleAuth = isDoubleAuth;
                this.verificationString = verificationString;
                this.userInput = '';
                this.onConfirmCallback = onConfirm;
                this.isOpen = true;
            },

            showPrompt({ message, title = 'Input Required', level = 'info', confirmText = 'Submit', placeholder = 'Enter details...', onConfirm }) {
                this.type = 'prompt';
                this.title = title;
                this.message = message;
                this.level = level;
                this.confirmText = confirmText;
                this.promptPlaceholder = placeholder;
                this.userInput = '';
                this.onConfirmCallback = onConfirm;
                this.isOpen = true;
            },

            confirmAction() {
                if (this.isDoubleAuth && this.userInput !== this.verificationString) {
                    return;
                }
                if (this.type === 'prompt' && !this.userInput.trim()) {
                    return;
                }
                if (this.onConfirmCallback) {
                    this.onConfirmCallback(this.userInput);
                }
                this.close();
            },

            close() {
                this.isOpen = false;
                setTimeout(() => {
                    this.onConfirmCallback = null;
                    this.userInput = '';
                }, 300); // Wait for transition
            }
        }));
    });

    // Global helper variables to replace `alert()` and `confirm()` globally where not directly using `$dispatch`
    window.SysAlert = function (message, title = 'Information', level = 'info') {
        window.dispatchEvent(new CustomEvent('sys-alert', { detail: { message, title, level } }));
    };

    window.SysConfirm = function (message, onConfirm, title = 'Confirmation', level = 'warning', confirmText = 'Yes', isDoubleAuth = false, verificationString = 'CONFIRM') {
        window.dispatchEvent(new CustomEvent('sys-confirm', {
            detail: { message, title, level, confirmText, isDoubleAuth, verificationString, onConfirm }
        }));
    };

    window.SysPrompt = function (message, onConfirm, title = 'Reason Required', level = 'info', confirmText = 'Submit', placeholder = 'Please provide details...') {
        window.dispatchEvent(new CustomEvent('sys-prompt', {
            detail: { message, title, level, confirmText, placeholder, onConfirm }
        }));
    };
</script>