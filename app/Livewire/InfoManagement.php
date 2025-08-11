<?php

namespace App\Livewire;

use App\Models\Info;
use App\Models\Language;
use Livewire\Component;
use function PHPUnit\Framework\isEmpty;
use function PHPUnit\Framework\isNull;

class InfoManagement extends Component
{
    public $selectedLanguage = '';
    public $selectedType = '';
    public $selectedStatus = '';
    public $deleteId = null;

    // Form properties for Create/Edit Info
    public $showModal = false;
    public $editMode = false;
    public $infoId = null;
    public $title = '';
    public $description = '';
    public $language_id = '';
    public $type = 'education';
    public $priority = 0;
    public $status = 'active';
    public $progress = null;

    protected $listeners = [
        'languageUpdated' => '$refresh',
        'load_language' => 'getLanguagesProperty'
    ];
    protected $rules = [
        'title' => 'required|string|max:255',
        'description' => 'required|string|max:1000',
        'type' => 'required|in:education,project',
        'priority' => 'required|integer|min:0|max:10',
        'status' => 'required|in:active,completion,effort,inactive',
        'progress' => 'nullable|integer|min:0|max:100',
    ];

    protected $messages = [
        'title.required' => 'عنوان الزامی است',
        'title.max' => 'عنوان نباید بیشتر از 255 کاراکتر باشد',
        'description.required' => 'توضیحات الزامی است',
        'description.max' => 'توضیحات نباید بیشتر از 1000 کاراکتر باشد',
        'type.required' => 'نوع محتوا الزامی است',
        'type.in' => 'نوع محتوا باید آموزشی یا پروژه باشد',
        'priority.required' => 'اولویت الزامی است',
        'priority.min' => 'اولویت نمی‌تواند منفی باشد',
        'priority.max' => 'اولویت نمی‌تواند بیشتر از 10 باشد',
        'status.required' => 'وضعیت الزامی است',
        'status.in' => 'وضعیت انتخاب شده معتبر نیست',
        'progress.min' => 'پیشرفت نمی‌تواند منفی باشد',
        'progress.max' => 'پیشرفت نمی‌تواند بیشتر از 100 باشد',
    ];

    public function mount()
    {
        // Initialize component
    }

    public function selectLanguage($languageId)
    {
        $this->selectedLanguage = $this->selectedLanguage == $languageId ? '' : $languageId;
        $this->dispatch('show-toast', [
            'message' => 'فیلتر زبان برنامه‌نویسی اعمال شد',
            'type' => 'success'
        ]);
    }

    public function resetFilters()
    {
        $this->selectedLanguage = '';
        $this->selectedType = '';
        $this->selectedStatus = '';

        $this->dispatch('show-toast', [
            'message' => 'تمام فیلترها پاک شدند',
            'type' => 'info'
        ]);
    }

    // Create/Edit Info Methods
    public function openCreateModal()
    {
        $this->resetForm();
        $this->editMode = false;
        $this->showModal = true;

        // Check existing priorities
        $this->checkExistingPriorities();
    }

    public function editInfo($infoId)
    {
        $info = Info::find($infoId);
        if ($info) {
            $this->infoId = $info->id;
            $this->title = $info->title;
            $this->description = $info->description;
            $this->language_id = $info->language_id;
            $this->type = $info->type;
            $this->priority = $info->priority;
            $this->status = $info->status;
            $this->progress = $info->progress;
            $this->editMode = true;
            $this->showModal = true;

            // Set rule for editing (exception for current title)
            $this->rules['title'] = 'required|string|max:255|unique:infos,title,' . $this->infoId;
        }
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->infoId = null;
        $this->title = '';
        $this->description = '';
        $this->language_id = '';
        $this->type = 'education';
        $this->priority = 0;
        $this->status = 'active';
        $this->progress = null;
        $this->resetValidation();

        // Reset rule for creating new
        $this->rules['title'] = 'required|string|max:255';
    }

    private function checkExistingPriorities()
    {
        $hasPriority = Info::where('priority', '>', 0)->exists();

        if ($hasPriority) {
            $this->dispatch('show-priority-info', [
                'message' => 'توجه: قبلاً آیتم‌هایی با اولویت تعریف شده‌اند. اولویت جدید را با دقت انتخاب کنید.',
                'type' => 'info'
            ]);
        } else {
            $this->dispatch('show-priority-info', [
                'message' => 'این اولین آیتم با اولویت خواهد بود. پیش‌فرض همه آیتم‌ها صفر است.',
                'type' => 'success'
            ]);
        }
    }

    public function save()
    {

        $this->validate();
//        try {
            if ($this->editMode) {
                // Edit existing info
                $info = Info::find($this->infoId);
                if ($info) {
                    $info->update([
                        'title' => $this->title,
                        'description' => $this->description,
                        'language_id' => $this->language_id,
                        'type' => $this->type,
                        'priority' => $this->priority,
                        'status' => $this->status,
                        'progress' => $this->progress,
                    ]);

                    $this->dispatch('show-toast', [
                        'message' => "آیتم \"{$this->title}\" با موفقیت ویرایش شد",
                        'type' => 'success'
                    ]);
                }
            } else {
                // Create new info
                Info::create([
                    'title' => $this->title,
                    'description' => $this->description,
                    'language_id' => $this->language_id,
                    'type' => $this->type,
                    'priority' => $this->priority,
                    'status' => $this->status,
                    'progress' => $this->progress,
                ]);

                $this->dispatch('show-toast', [
                    'message' => "آیتم \"{$this->title}\" با موفقیت اضافه شد",
                    'type' => 'success'
                ]);
            }

            $this->closeModal();

//        } catch (\Exception $e) {
//            $this->dispatch('show-toast', [
//                'message' => 'خطا در ذخیره اطلاعات: ' . $e->getMessage(),
//                'type' => 'error'
//            ]);
//        }
    }

    public function viewInfo($infoId)
    {
        $info = Info::with(['language', 'language.parent'])->find($infoId);
        if ($info) {
            $this->dispatch('show-info-details', [
                'info' => $info->toArray()
            ]);
        }
    }

    public function settingsInfo($infoId)
    {
        $info = Info::find($infoId);
        if ($info) {
            $this->dispatch('show-toast', [
                'message' => "تنظیمات: {$info->title}",
                'type' => 'info'
            ]);
            // You can open settings modal here
        }
    }

    public function confirmDelete($infoId)
    {
        $this->deleteId = $infoId;
        $this->deleteInfo();
    }

    public function deleteInfo()
    {
        if ($this->deleteId) {
            $info = Info::find($this->deleteId);
            if ($info) {
                $title = $info->title;
                $info->delete();

                $this->dispatch('show-toast', [
                    'message' => "آیتم \"{$title}\" با موفقیت حذف شد",
                    'type' => 'success'
                ]);

                $this->deleteId = null;
            }
        }
    }

    public function getLanguagesProperty()
    {
        return Language::with('parent')
            ->orderBy('priority', 'desc')
            ->get();
    }
    public function getLanguagesParentsProperty()
    {
        return Language::whereNull('parent_id')
            ->with('children') // Eager load children to prevent N+1 queries
            ->orderBy('priority', 'desc')
            ->get();
    }

    public function getInfosProperty()
    {
        $query = Info::with(['language', 'language.parent'])
            ->orderBy('priority', 'desc')
            ->orderBy('created_at', 'desc');

        // Language filter
        if ($this->selectedLanguage) {
            $query->where('language_id', $this->selectedLanguage);
        }

        // Type filter
        if ($this->selectedType) {
            $query->where('type', $this->selectedType);
        }

        // Status filter
        if ($this->selectedStatus) {
            $query->where('status', $this->selectedStatus);
        }

        return $query->get();
    }

    public function render()
    {
        return view('livewire.info-management', [
            'languages' => $this->languages,
            'infos' => $this->infos,
        ]);
    }
}
