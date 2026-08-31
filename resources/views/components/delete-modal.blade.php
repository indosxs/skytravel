<div x-data="{ open: false, actionUrl: '', itemName: '' }"
    @open-delete-modal.window="open = true; actionUrl = $event.detail.url; itemName = $event.detail.name" x-show="open"
    class="relative z-50 print:hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true"
    style="display: none;">

    <!-- Backdrop -->
    <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"></div>

    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <!-- Modal Panel -->
            <div x-show="open" @click.away="open = false" x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-slate-100">

                <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div
                            class="mx-auto flex h-16 w-16 flex-shrink-0 items-center justify-center rounded-full bg-rose-100 sm:mx-0 shadow-inner">
                            <svg class="h-8 w-8 text-rose-600" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                            <h3 class="text-xl font-bold leading-6 text-slate-900" id="modal-title">Konfirmasi Hapus
                                Data</h3>
                            <div class="mt-2">
                                <p class="text-sm text-slate-500 mb-2">Apakah Anda yakin ingin menghapus data <strong
                                        x-text="itemName" class="text-slate-800"></strong>?</p>
                                <p
                                    class="text-xs text-rose-500 bg-rose-50 p-2 rounded-lg border border-rose-100 inline-block font-medium">
                                    Tindakan ini akan memindahkan data ke tempat sampah (Soft Delete).</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-slate-50 px-4 py-4 sm:flex sm:flex-row-reverse sm:px-6 border-t border-slate-100 gap-3">
                    <form :action="actionUrl" method="POST" class="inline-flex w-full sm:w-auto">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="w-full sm:w-auto bg-rose-600 hover:bg-rose-700 text-white shadow-lg shadow-rose-600/30 rounded-xl px-5 py-2.5 font-semibold transition-all">
                            Ya, Hapus Data
                        </button>
                    </form>
                    <button type="button" @click="open = false"
                        class="mt-3 inline-flex w-full justify-center sm:mt-0 sm:w-auto bg-white text-slate-700 hover:bg-slate-100 rounded-xl px-5 py-2.5 font-medium border border-slate-300 transition-all">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>