<?php

namespace App\Livewire;

use Livewire\Component;

class Language extends Component
{

    public $name;
    public $parent_id;
    public $priority = 1;
    public $language_id = null;
    public $isEditing = false;

    public $languages;

    protected $rules = [
        'name' => 'required|string|max:255',
        'parent_id' => 'nullable|exists:languages,id',
        'priority' => 'required|integer|min:1',
    ];

    protected $listeners = [
        'openModalLang' => 'openModalLang',
        'editLanguage' => 'edit'
    ];

    public function mount()
    {
        $this->languages = \App\Models\Language::all();
    }

    public function openModalLang()
    {
        $this->resetForm();
        // ارسال رویداد به JavaScript برای باز کردن مدال
        $this->dispatch('show-language-modal');
    }

    public function closeModalLanguage()
    {
        $this->resetForm();
        // ارسال رویداد به JavaScript برای بستن مدال
        $this->dispatch('hide-language-modal');
    }

    public function save()
    {
        $this->validate();

        if ($this->isEditing) {
            $language = \App\Models\Language::findOrFail($this->language_id);
            $language->update([
                'name' => $this->name,
                'parent_id' => $this->parent_id,
                'priority' => $this->priority,
            ]);
            session()->flash('message', 'زبان با موفقیت ویرایش شد.');
        } else {
            \App\Models\Language::create([
                'name' => $this->name,
                'parent_id' => $this->parent_id,
                'priority' => $this->priority,
            ]);
            session()->flash('message', 'زبان با موفقیت اضافه شد.');
        }

        // بروزرسانی لیست زبان‌ها
        $this->languages = \App\Models\Language::all();

        // بستن مدال
        $this->dispatch('hide-language-modal');
        $this->dispatch("load_language");
        $this->resetForm();
    }

    public function edit($id)
    {
        $language = \App\Models\Language::findOrFail($id);
        $this->language_id = $language->id;
        $this->name = $language->name;
        $this->parent_id = $language->parent_id;
        $this->priority = $language->priority;
        $this->isEditing = true;

        // باز کردن مدال برای ویرایش
        $this->dispatch('show-language-modal');
    }

    public function resetForm()
    {
        $this->name = '';
        $this->parent_id = null;
        $this->priority = 1;
        $this->language_id = null;
        $this->isEditing = false;
    }

    public function deleteLang($id)
    {
        \App\Models\Language::find($id)->delete();
        $this->dispatch("load_language");
        $this->closeModalLanguage();
    }
    public function render()
    {
        return view('livewire.language');
    }
}
