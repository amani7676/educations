<div>

        <!-- Modal -->
        <div class="modal fade" id="languageModal" tabindex="-1" aria-labelledby="languageModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="languageModalLabel">{{ $isEditing ? 'ویرایش زبان' : 'افزودن زبان جدید' }}</h5>
                        <button type="button" class="btn-close" wire:click="closeModalLanguage" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        @if (session()->has('message'))
                            <div class="alert alert-success">
                                {{ session('message') }}
                            </div>
                        @endif

                        <form wire:submit.prevent="save">
                            <div class="mb-3">
                                <label for="name" class="form-label">نام زبان</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" wire:model="name">
                                @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="parent_id" class="form-label">زبان والد (اختیاری)</label>
                                <select class="form-select @error('parent_id') is-invalid @enderror" id="parent_id" wire:model="parent_id">
                                    <option value="">بدون والد</option>
                                    @foreach ($languages as $lang)
                                        <option value="{{ $lang->id }}">{{ $lang->name }}</option>
                                    @endforeach
                                </select>
                                @error('parent_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="priority" class="form-label">اولویت</label>
                                <input type="number" class="form-control @error('priority') is-invalid @enderror" id="priority" wire:model="priority">
                                @error('priority')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" wire:click="closeModalLanguage">بستن</button>
                                <button type="submit" class="btn btn-primary">{{ $isEditing ? 'ویرایش' : 'افزودن' }}</button>

                                @if($isEditing)
                                    <button type="button" class="btn btn-danger" wire:click="deleteLang({{ $this->language_id}})">حذف</button>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>


    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // رویداد باز کردن مدال
            window.addEventListener('show-language-modal', () => {
                let modal = new bootstrap.Modal(document.getElementById('languageModal'));
                modal.show();
                console.log('Modal opened');
            });

            // رویداد بستن مدال
            window.addEventListener('hide-language-modal', () => {
                let modalElement = document.getElementById('languageModal');
                let modal = bootstrap.Modal.getInstance(modalElement);
                if (modal) {
                    modal.hide();
                } else {
                    // اگر instance وجود نداشت، مستقیماً پنهان کن
                    modalElement.style.display = 'none';
                    document.body.classList.remove('modal-open');
                    let backdrop = document.querySelector('.modal-backdrop');
                    if (backdrop) {
                        backdrop.remove();
                    }
                }
                console.log('Modal closed');
            });
        });
    </script>
</div>
