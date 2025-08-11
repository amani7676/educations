<div>
    <div class="container-fluid py-4">
        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-0">
                            <i class="fas fa-project-diagram me-2 text-primary"></i>
                            مدیریت اطلاعات و پروژه‌ها
                        </h3>
                        <p class="text-muted mt-1">مدیریت آیتم‌های آموزشی و پروژه‌های برنامه‌نویسی</p>
                    </div>
                    <button class="btn btn-primary" wire:click="openCreateModal">
                        <i class="fas fa-plus me-2"></i>
                        آیتم جدید
                    </button>
                    <button class="btn btn-primary mb-3" wire:click="$dispatch('openModalLang')">افزودن زبان جدید</button>
                </div>
            </div>
        </div>

        <!-- Top Menu -->
{{--        <div class="row mb-4">--}}
{{--            <div class="col-12">--}}
{{--                <div class="top-menu">--}}
{{--                    <!-- We use justify-content-start to align items to the left -->--}}
{{--                    <ul class="navbar-nav d-flex flex-row justify-content-start w-100 mb-0">--}}
{{--                        @foreach($this->languagesParents as $language)--}}
{{--                            --}}{{-- Check if the language has children --}}
{{--                            @if($language->children->isNotEmpty())--}}
{{--                                --}}{{-- If it has children, render a dropdown --}}
{{--                                <li class="nav-item dropdown" style="margin-left: 22px;">--}}
{{--                                    <a class="nav-link dropdown-toggle menu-item px-4 py-3 {{ $selectedLanguage == $language->id ? 'active' : '' }}"--}}
{{--                                       href="#"--}}
{{--                                       id="navbarDropdown-{{ $language->id }}"--}}
{{--                                       role="button"--}}
{{--                                       data-bs-toggle="dropdown"--}}
{{--                                       aria-expanded="false">--}}
{{--                                        <i class="fab fa-{{ strtolower($language->name) == 'javascript' ? 'js-square' : strtolower($language->name) }} me-2"></i>--}}
{{--                                        {{ $language->name }}--}}
{{--                                    </a>--}}
{{--                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown-{{ $language->id }}" >--}}
{{--                                        --}}{{-- Add a link for the parent language itself --}}
{{--                                        <li  style="margin-left: 22px;">--}}
{{--                                            <a class="dropdown-item {{ $selectedLanguage == $language->id ? 'active' : '' }}"--}}
{{--                                               href="#"--}}
{{--                                               wire:click.prevent="$dispatch('editLanguage', { id: {{ $language->id }} })">--}}
{{--                                                {{ $language->name }} (General)--}}
{{--                                            </a>--}}
{{--                                        </li>--}}
{{--                                        --}}{{-- Loop through children and render them as dropdown items --}}
{{--                                        @foreach($language->children as $child)--}}
{{--                                            <li  style="margin-left: 22px;" >--}}
{{--                                                <a class="dropdown-item {{ $selectedLanguage == $child->id ? 'active' : '' }}"--}}
{{--                                                   href="#"--}}
{{--                                                   wire:click.prevent="$dispatch('editLanguage', { id: {{ $child->id }} })">--}}
{{--                                                    <i class="fab fa-{{ strtolower($child->name) == 'react' ? 'react' : strtolower($child->name) }} me-2"></i>--}}
{{--                                                    {{ $child->name }}--}}
{{--                                                </a>--}}
{{--                                            </li>--}}
{{--                                        @endforeach--}}
{{--                                    </ul>--}}
{{--                                </li>--}}
{{--                            @else--}}
{{--                                --}}{{-- If it has no children, render a simple link --}}
{{--                                <li class="nav-item"  style="margin-left: 22px;">--}}
{{--                                    <a class="nav-link menu-item px-4 py-3 {{ $selectedLanguage == $language->id ? 'active' : '' }}"--}}
{{--                                       href="#"--}}
{{--                                       wire:click.prevent="$dispatch('editLanguage', { id: {{ $language->id }} })"--}}
{{--                                       data-bs-toggle="tooltip" title="{{ $language->name }}">--}}
{{--                                        <i class="fab fa-{{ strtolower($language->name)}} me-2"></i>--}}
{{--                                        {{ $language->name }}--}}
{{--                                    </a>--}}
{{--                                </li>--}}
{{--                            @endif--}}
{{--                        @endforeach--}}
{{--                    </ul>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
        <!-- Top Menu -->


        <!-- Top Menu -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="top-menu">
                    <!-- We use justify-content-start to align items to the left -->
                    <ul class="navbar-nav d-flex flex-row-reverse justify-content-start w-100 mb-0">
                        @foreach($this->languagesParents as $language)
                            @include('partials.language-menu-item', ['language' => $language, 'level' => 0])
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>






        <!-- Priority Info Alert -->
        <div class="row mb-4" id="priorityAlert" style="display: none;">
            <div class="col-12">
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="fas fa-info-circle me-2"></i>
                    <span id="priorityMessage"></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>

        <!-- Priority Items (priority > 0 and max 3 items) -->
        <div class="cards-grid" wire:loading.remove>
            @forelse($infos as $index => $info)
                @if($info->priority > 0 && $index < 3)
                    <div class="info-card-wrapper" style="animation-delay: {{ ($index + 1) * 0.1 }}s">
                        <div class="card info-card h-100 priority-card">
                            <div class="card-header">
                                <div class="card-header-content">
                                    <div class="language-hierarchy">
                                        @if($info->language->parent_id)
                                            <span class="parent-lang">{{ $info->language->parent->name }}</span>
                                            <i class="fas fa-angle-left hierarchy-arrow" style="color: white;"></i>
                                            <span class="child-lang">{{ $info->language->name }}</span>
                                        @else
                                            <span class="single-lang">{{ $info->language->name }}</span>
                                        @endif
                                    </div>
                                    <div class="card-icons">
                                        <span class="priority-star">
                                            <i class="fas fa-star text-warning"></i>
                                            {{ $info->priority }}
                                        </span>
                                        <i class="fas {{ $info->type == 'education' ? 'fa-graduation-cap' : 'fa-project-diagram' }} card-type-icon"></i>
                                    </div>
                                </div>
                                <span class="badge status-badge
                                @if($info->status == 'active') badge-success
                                @elseif($info->status == 'completion') badge-primary
                                @elseif($info->status == 'effort') badge-warning
                                @else badge-secondary @endif">
                                @switch($info->status)
                                        @case('active') فعال @break
                                        @case('completion') تکمیل شده @break
                                        @case('effort') در حال تلاش @break
                                        @default غیرفعال
                                    @endswitch
                            </span>
                            </div>
                            <div class="card-body">
                                <h6 class="card-title">{{ $info->title }}</h6>
                                <p class="card-text">{{ Str::limit($info->description, 150) }}</p>
                                <div class="card-meta">
                                <span class="badge type-badge">
                                    <i class="fas {{ $info->type == 'education' ? 'fa-graduation-cap' : 'fa-project-diagram' }} me-1"></i>
                                    {{ $info->type == 'education' ? 'آموزشی' : 'پروژه' }}
                                </span>
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        {{ $info->created_at->diffForHumans() }}
                                    </small>
                                </div>
                                @if($info->progress !== null)
                                    <div class="progress mt-3">
                                        <div
                                            class="progress-bar @if($info->status == 'completion') bg-primary @elseif($info->status == 'effort') bg-warning @elseif($info->status == 'active') bg-success @else bg-secondary @endif"
                                            style="width: {{ $info->progress }}%"></div>
                                    </div>
                                    <small
                                        class="@if($info->status == 'completion') text-primary @elseif($info->status == 'effort') text-warning @elseif($info->status == 'active') text-success @else text-secondary @endif mt-2 d-block fw-bold">
                                        @if($info->status == 'completion')
                                            <i class="fas fa-check-circle me-1"></i>تکمیل شده
                                        @elseif($info->status == 'effort')
                                            <i class="fas fa-spinner me-1"></i>پیشرفت: {{ $info->progress }}%
                                        @elseif($info->status == 'active')
                                            <i class="fas fa-chart-line me-1"></i>پیشرفت: {{ $info->progress }}%
                                        @else
                                            <i class="fas fa-pause me-1"></i>پیشرفت: {{ $info->progress }}%
                                        @endif
                                    </small>
                                @endif
                            </div>
                            <div class="card-footer">
                                <div class="btn-group w-100" role="group">
                                    <button class="btn btn-outline-primary action-btn"
                                            wire:click="editInfo({{ $info->id }})"
                                            title="ویرایش">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-outline-info action-btn"
                                            wire:click="viewInfo({{ $info->id }})"
                                            title="مشاهده">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-outline-success action-btn"
                                            wire:click="settingsInfo({{ $info->id }})"
                                            title="تنظیمات">
                                        <i class="fas fa-cog"></i>
                                    </button>
                                    <button class="btn btn-outline-danger action-btn"
                                            wire:click="confirmDelete({{ $info->id }})"
                                            title="حذف">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @empty
                <!-- Empty State for Priority -->
                <div class="empty-state" id="emptyState">
                    <div class="empty-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h4 class="empty-title">هیچ اولویت‌بندی وجود ندارد</h4>
                    <p class="empty-description">آیتم‌هایی با اولویت بالاتر از صفر اینجا نمایش داده می‌شوند</p>
                </div>
            @endforelse
        </div>

        <!-- Filter Section -->
        <div class="filter-section mt-5">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="language" class="form-label">
                        <i class="fas fa-code me-2"></i>زبان برنامه‌نویسی
                    </label>
                    <select wire:model.live="selectedLanguage" class="form-select filter-select" id="language">
                        <option value="">همه زبان‌ها</option>
                        @foreach($languages as $language)
                            <option value="{{ $language->id }}">
                                @if($language->parent_id)
                                    {{ $language->parent->name }} > {{ $language->name }}
                                @else
                                    {{ $language->name }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="type" class="form-label">
                        <i class="fas fa-layer-group me-2"></i>نوع محتوا
                    </label>
                    <select wire:model.live="selectedType" class="form-select filter-select" id="type">
                        <option value="">همه انواع</option>
                        <option value="education">آموزشی</option>
                        <option value="project">پروژه</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="status" class="form-label">
                        <i class="fas fa-flag me-2"></i>وضعیت پیشرفت
                    </label>
                    <select wire:model.live="selectedStatus" class="form-select filter-select" id="status">
                        <option value="">همه وضعیت‌ها</option>
                        <option value="active">فعال</option>
                        <option value="completion">تکمیل شده</option>
                        <option value="effort">در حال تلاش</option>
                        <option value="inactive">غیرفعال</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Loading State -->
        <div wire:loading class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">در حال بارگذاری...</span>
            </div>
            <p class="mt-2 text-muted">در حال بارگذاری...</p>
        </div>

        <!-- All Items (Filter Results) -->
        <div class="cards-grid mt-4" wire:loading.remove>
            @forelse($infos as $index => $info)
                <div class="info-card-wrapper" style="animation-delay: {{ ($index + 1) * 0.1 }}s">
                    <div class="card info-card h-100">
                        <div class="card-header">
                            <div class="card-header-content">
                                <div class="language-hierarchy">
                                    @if($info->language->parent_id)
                                        <span class="parent-lang">{{ $info->language->parent->name }}</span>
                                        <i class="fas fa-angle-left hierarchy-arrow" style="color: white;"></i>
                                        <span class="child-lang">{{ $info->language->name }}</span>
                                    @else
                                        <span class="single-lang">{{ $info->language->name }}</span>
                                    @endif
                                </div>
                                <div class="card-icons">
                                    @if($info->priority > 0)
                                        <span class="priority-star">
                                            <i class="fas fa-star text-warning"></i>
                                            {{ $info->priority }}
                                        </span>
                                    @endif
                                    <i class="fas {{ $info->type == 'education' ? 'fa-graduation-cap' : 'fa-project-diagram' }} card-type-icon"></i>
                                </div>
                            </div>
                            <span class="badge status-badge
                                @if($info->status == 'active') badge-success
                                @elseif($info->status == 'completion') badge-primary
                                @elseif($info->status == 'effort') badge-warning
                                @else badge-secondary @endif">
                                @switch($info->status)
                                    @case('active') فعال @break
                                    @case('completion') تکمیل شده @break
                                    @case('effort') در حال تلاش @break
                                    @default غیرفعال
                                @endswitch
                            </span>
                        </div>
                        <div class="card-body">
                            <h6 class="card-title">{{ $info->title }}</h6>
                            <p class="card-text">{{ Str::limit($info->description, 150) }}</p>
                            <div class="card-meta">
                                <span class="badge type-badge">
                                    <i class="fas {{ $info->type == 'education' ? 'fa-graduation-cap' : 'fa-project-diagram' }} me-1"></i>
                                    {{ $info->type == 'education' ? 'آموزشی' : 'پروژه' }}
                                </span>
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    {{ $info->created_at->diffForHumans() }}
                                </small>
                            </div>
                            @if($info->progress !== null)
                                <div class="progress mt-3">
                                    <div
                                        class="progress-bar @if($info->status == 'completion') bg-primary @elseif($info->status == 'effort') bg-warning @elseif($info->status == 'active') bg-success @else bg-secondary @endif"
                                        style="width: {{ $info->progress }}%"></div>
                                </div>
                                <small
                                    class="@if($info->status == 'completion') text-primary @elseif($info->status == 'effort') text-warning @elseif($info->status == 'active') text-success @else text-secondary @endif mt-2 d-block fw-bold">
                                    @if($info->status == 'completion')
                                        <i class="fas fa-check-circle me-1"></i>تکمیل شده
                                    @elseif($info->status == 'effort')
                                        <i class="fas fa-spinner me-1"></i>پیشرفت: {{ $info->progress }}%
                                    @elseif($info->status == 'active')
                                        <i class="fas fa-chart-line me-1"></i>پیشرفت: {{ $info->progress }}%
                                    @else
                                        <i class="fas fa-pause me-1"></i>پیشرفت: {{ $info->progress }}%
                                    @endif
                                </small>
                            @endif
                        </div>
                        <div class="card-footer">
                            <div class="btn-group w-100" role="group">
                                <button class="btn btn-outline-primary action-btn"
                                        wire:click="editInfo({{ $info->id }})"
                                        title="ویرایش">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-outline-info action-btn"
                                        wire:click="viewInfo({{ $info->id }})"
                                        title="مشاهده">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-outline-success action-btn"
                                        wire:click="settingsInfo({{ $info->id }})"
                                        title="تنظیمات">
                                    <i class="fas fa-cog"></i>
                                </button>
                                <button class="btn btn-outline-danger action-btn"
                                        wire:click="confirmDelete({{ $info->id }})"
                                        title="حذف">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <!-- Empty State for All Items -->
                <div class="empty-state" id="emptyState">
                    <div class="empty-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h4 class="empty-title">هیچ نتیجه‌ای یافت نشد</h4>
                    <p class="empty-description">
                        @if($selectedLanguage || $selectedType || $selectedStatus)
                            لطفاً فیلترهای مختلف را امتحان کنید.
                        @else
                            محتوای جدیدی اضافه کنید.
                        @endif
                    </p>
                    @if($selectedLanguage || $selectedType || $selectedStatus)
                        <button wire:click="resetFilters" class="btn btn-primary">
                            <i class="fas fa-refresh me-2"></i>پاک کردن فیلترها
                        </button>
                    @endif
                </div>
            @endforelse
        </div>

        <!-- Create/Edit Info Modal -->
        @if($showModal)
            <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="fas {{ $editMode ? 'fa-edit' : 'fa-plus' }} me-2"></i>
                                {{ $editMode ? 'ویرایش آیتم' : 'آیتم جدید' }}
                            </h5>
                            <button type="button" class="btn-close" wire:click="closeModal"></button>
                        </div>

                        <div class="modal-body">
                            <form wire:submit.prevent="save">
                                <div class="row">
                                    <div class="col-md-8 mb-3">
                                        <label for="title" class="form-label">
                                            <i class="fas fa-heading me-1"></i>عنوان *
                                        </label>
                                        <input type="text"
                                               class="form-control @error('title') is-invalid @enderror"
                                               id="title"
                                               wire:model="title"
                                               placeholder="عنوان آیتم را وارد کنید">
                                        @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="language_id" class="form-label">
                                            <i class="fas fa-code me-1"></i>زبان برنامه‌نویسی *
                                        </label>
                                        <select class="form-select @error('language_id') is-invalid @enderror"
                                                id="language_id"
                                                wire:model="language_id">
                                            <option value="">انتخاب زبان</option>
                                            @foreach($languages as $language)
                                                <option value="{{ $language->id }}">
                                                    @if($language->parent_id)
                                                        {{ $language->parent->name }} > {{ $language->name }}
                                                    @else
                                                        {{ $language->name }}
                                                    @endif
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('language_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">
                                        <i class="fas fa-align-left me-1"></i>توضیحات *
                                    </label>
                                    <textarea class="form-control @error('description') is-invalid @enderror"
                                              id="description"
                                              rows="4"
                                              wire:model="description"
                                              placeholder="توضیحات کامل آیتم را وارد کنید..."></textarea>
                                    @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">
                                        <span id="charCount">{{ strlen($description) }}</span>/1000 کاراکتر
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <label for="type" class="form-label">
                                            <i class="fas fa-layer-group me-1"></i>نوع *
                                        </label>
                                        <select class="form-select @error('type') is-invalid @enderror"
                                                id="type"
                                                wire:model="type">
                                            <option value="education">آموزشی</option>
                                            <option value="project">پروژه</option>
                                        </select>
                                        @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label for="priority" class="form-label">
                                            <i class="fas fa-star me-1"></i>اولویت *
                                        </label>
                                        <select class="form-select @error('priority') is-invalid @enderror"
                                                id="priority"
                                                wire:model="priority">
                                            @for($i = 0; $i <= 10; $i++)
                                                <option value="{{ $i }}">
                                                    {{ $i }} @if($i === 0)
                                                        (بدون اولویت)
                                                    @elseif($i >= 8)
                                                        (خیلی مهم)
                                                    @elseif($i >= 5)
                                                        (مهم)
                                                    @else (معمولی) @endif
                                                </option>
                                            @endfor
                                        </select>
                                        @error('priority')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label for="status" class="form-label">
                                            <i class="fas fa-flag me-1"></i>وضعیت *
                                        </label>
                                        <select class="form-select @error('status') is-invalid @enderror"
                                                id="status"
                                                wire:model="status">
                                            <option value="active">فعال</option>
                                            <option value="effort">در حال تلاش</option>
                                            <option value="completion">تکمیل شده</option>
                                            <option value="inactive">غیرفعال</option>
                                        </select>
                                        @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label for="progress" class="form-label">
                                            <i class="fas fa-chart-line me-1"></i>پیشرفت (%)
                                        </label>
                                        <input type="number"
                                               class="form-control @error('progress') is-invalid @enderror"
                                               id="progress"
                                               wire:model="progress"
                                               min="0" max="100"
                                               placeholder="0-100">
                                        @error('progress')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>راهنما:</strong>
                                    آیتم‌های با اولویت بالاتر از 0 در بخش اولویت‌بندی نمایش داده می‌شوند.
                                    حداکثر 3 آیتم با بالاترین اولویت نمایش داده می‌شود.
                                </div>
                            </form>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" wire:click="closeModal">
                                انصراف
                            </button>
                            <button type="button" class="btn btn-primary" wire:click="save">
                                <i class="fas fa-save me-2"></i>
                                {{ $editMode ? 'ذخیره تغییرات' : 'ایجاد آیتم' }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- View Info Modal -->
        <div class="modal fade" id="viewModal" tabindex="-1" wire:ignore.self>
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-eye me-2"></i>مشاهده جزئیات
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" id="viewModalBody">
                        <!-- Content will be loaded via JavaScript -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            بستن
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div class="modal fade" id="deleteModal" tabindex="-1" wire:ignore.self>
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title text-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>تأیید حذف
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-warning">
                            <i class="fas fa-warning me-2"></i>
                            آیا از حذف این آیتم اطمینان دارید؟
                        </div>
                        <p class="text-danger">
                            <strong>توجه:</strong> این عمل غیرقابل بازگشت است.
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            انصراف
                        </button>
                        <button type="button" class="btn btn-danger"
                                wire:click="deleteInfo"
                                data-bs-dismiss="modal">
                            <i class="fas fa-trash me-2"></i>حذف نهایی
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{--        show add and edit language modal component--}}
        <livewire:language />
    </div>


    <style>
        @import url('https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700&display=swap');

        * {
            font-family: 'Vazirmatn', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Ccircle cx='30' cy='30' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 1;
        }

        .main-container {
            position: relative;
            z-index: 2;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            margin: 20px;
            min-height: calc(100vh - 40px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }

        /* Top Menu Styles */
        .top-menu {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 20px;
            padding: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }

        .menu-item {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border-radius: 50px;
            color: rgba(255, 255, 255, 0.8) !important;
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            cursor: pointer;
        }

        .menu-item:hover {
            background: rgba(255, 255, 255, 0.2);
            color: white !important;
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        .menu-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .menu-item:hover::before {
            left: 100%;
        }

        /* Priority Languages Section */
        .priority-section {
            margin-bottom: 40px;
            animation: fadeInUp 0.8s ease-out;
        }

        .section-title {
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 25px;
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 2px;
        }

        .languages-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .language-card {
            background: linear-gradient(145deg, #ffffff, #f8f9fa);
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(102, 126, 234, 0.1);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
            position: relative;
            overflow: hidden;
            animation: slideInUp 0.6s ease-out;
        }

        .language-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(102, 126, 234, 0.05) 0%, transparent 70%);
            transition: all 0.6s;
            transform: scale(0);
        }

        .language-card:hover {
            transform: translateY(-15px) scale(1.03);
            box-shadow: 0 25px 50px rgba(102, 126, 234, 0.25);
            border-color: #667eea;
        }

        .language-card:hover::before {
            transform: scale(1);
        }

        .language-card.selected {
            background: linear-gradient(145deg, #667eea, #764ba2) !important;
            color: white;
            transform: translateY(-10px) scale(1.05);
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.4);
        }

        .language-card.selected .language-hierarchy span,
        .language-card.selected .priority-badge,
        .language-card.selected .stat {
            background: rgba(255, 255, 255, 0.2) !important;
            color: white !important;
        }

        .language-card.selected .language-icon {
            color: white !important;
        }

        .language-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: #667eea;
            text-align: center;
            animation: pulse 2s infinite;
        }

        .language-hierarchy {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
        }

        .parent-lang, .child-lang, .single-lang {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .hierarchy-arrow {
            margin: 0 10px;
            color: #667eea;
            font-size: 1.2rem;
        }

        .priority-badge {
            background: linear-gradient(45deg, #28a745, #20c997);
            color: white;
            padding: 6px 12px;
            border-radius: 25px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 10px;
        }

        .language-stats {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
        }

        .stat {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
            padding: 8px 15px;
            border-radius: 15px;
            font-size: 0.85rem;
            font-weight: 500;
            flex: 1;
            margin: 0 5px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .stat:hover {
            background: #667eea;
            color: white;
            transform: scale(1.05);
        }

        /* Filter Section */
        .filter-section {
            background: linear-gradient(145deg, #f8f9fa, #ffffff);
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }

        .filter-select {
            transition: all 0.3s ease;
            border: 2px solid rgba(102, 126, 234, 0.2);
            border-radius: 15px;
            padding: 12px 16px;
            background: white;
        }

        .filter-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
            transform: translateY(-2px);
        }

        .form-label {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 10px;
        }

        /* Info Cards Section */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            padding: 20px 0;
        }

        .info-card-wrapper {
            animation: fadeInUp 0.6s ease-out;
        }

        .info-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border-radius: 25px;
            overflow: hidden;
            border: none;
            position: relative;
            background: linear-gradient(145deg, #ffffff, #f8f9fa);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
        }

        .info-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(102, 126, 234, 0.03), rgba(118, 75, 162, 0.03));
            opacity: 0;
            transition: opacity 0.4s;
            pointer-events: none;
        }

        .info-card:hover {
            transform: translateY(-20px) scale(1.02);
            box-shadow: 0 30px 60px rgba(102, 126, 234, 0.25);
        }

        .info-card:hover::before {
            opacity: 1;
        }

        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 25px;
            position: relative;
            border: none;
        }

        .card-header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .card-header .language-hierarchy .parent-lang,
        .card-header .language-hierarchy .child-lang,
        .card-header .language-hierarchy .single-lang {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .card-type-icon {
            font-size: 1.5rem;
            opacity: 0.9;
            color: white;
        }

        .status-badge {
            position: absolute;
            top: 1px;
            right: 82%;
            z-index: 3;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 20px;
        }

        .badge-success {
            background: linear-gradient(45deg, #28a745, #20c997) !important;
        }

        .badge-primary {
            background: linear-gradient(45deg, #007bff, #0056b3) !important;
        }

        .badge-warning {
            background: linear-gradient(45deg, #ffc107, #ff8c00) !important;
            color: #212529 !important;
        }

        .badge-secondary {
            background: linear-gradient(45deg, #6c757d, #495057) !important;
        }

        .card-body {
            padding: 30px;
            position: relative;
            z-index: 2;
        }

        .card-title {
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .card-text {
            color: #6c757d;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .card-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .type-badge {
            background: rgba(102, 126, 234, 0.1) !important;
            color: #667eea !important;
            border: 1px solid rgba(102, 126, 234, 0.3) !important;
            padding: 8px 15px;
            border-radius: 15px;
            font-weight: 500;
        }

        .progress {
            height: 10px;
            border-radius: 10px;
            background: rgba(102, 126, 234, 0.1);
            overflow: hidden;
        }

        .progress-bar {
            border-radius: 10px;
            transition: width 0.8s ease;
            background: linear-gradient(45deg, #667eea, #764ba2);
            position: relative;
        }

        .progress-bar::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            animation: shimmer 2s infinite;
        }

        /* Action Buttons */
        .card-footer {
            padding: 20px 30px;
            background: rgba(248, 249, 250, 0.8);
            border: none;
        }

        .action-btn {
            transition: all 0.3s ease;
            border-radius: 12px;
            position: relative;
            overflow: hidden;
            padding: 10px 15px;
            border: 2px solid transparent;
        }

        .action-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .btn-outline-primary:hover {
            background: linear-gradient(45deg, #007bff, #0056b3);
        }

        .btn-outline-info:hover {
            background: linear-gradient(45deg, #17a2b8, #138496);
        }

        .btn-outline-success:hover {
            background: linear-gradient(45deg, #28a745, #1e7e34);
        }

        .btn-outline-danger:hover {
            background: linear-gradient(45deg, #dc3545, #bd2130);
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(50px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
            100% {
                transform: scale(1);
            }
        }

        @keyframes shimmer {
            0% {
                left: -100%;
            }
            100% {
                left: 100%;
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .main-container {
                margin: 10px;
                border-radius: 20px;
            }

            .languages-grid {
                grid-template-columns: 1fr;
            }

            .cards-grid {
                grid-template-columns: 1fr;
            }

            .language-hierarchy {
                flex-direction: column;
                gap: 8px;
            }

            .hierarchy-arrow {
                transform: rotate(90deg);
            }

            .card-header-content {
                flex-direction: column;
                gap: 15px;
            }

            .status-badge {
                position: static;
                margin-top: 10px;
            }
        }

        @media (max-width: 576px) {
            .filter-section {
                padding: 15px;
            }

            .language-card {
                padding: 20px;
            }

            .card-body {
                padding: 20px;
            }
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            animation: fadeInUp 0.8s ease-out;
        }

        .empty-icon {
            font-size: 4rem;
            color: #667eea;
            margin-bottom: 25px;
            animation: pulse 2s infinite;
        }

        .empty-title {
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .empty-description {
            color: #6c757d;
            font-size: 1.1rem;
        }

        /* Loading Spinner */
        .spinner-border {
            width: 3rem;
            height: 3rem;
        }

        .navbar-nav {
            position: relative;
        }
        .nav-item {
            position: relative;
        }
        .nav-item .sub-menu {
            display: none; /* Hide sub-menu by default */
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .nav-item:hover > .sub-menu {
            display: block; /* Show sub-menu on hover */
        }
        .nav-link {
            color: #333;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
        }
        .nav-link:hover {
            background-color: #f8f9fa;
        }
        .nav-item .sub-menu .nav-item {
            margin-left: 22px; /* Indentation for sub-menu items */
        }
        .nav-link.active {
            font-weight: bold;
            background-color: #e9ecef;
        }
        .nav-item .sub-menu li a {
            padding: 8px 15px;
        }

        .top-menu {
            background: linear-gradient(90deg, #6b48ff, #a663cc);
            padding: 10px 20px;
            border-radius: 10px;
        }
        .navbar-nav {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .nav-item {
            position: relative;
            margin-right: 15px;
        }
        .nav-item .sub-menu {
            display: none;
            list-style: none;
            padding: 0;
            margin: 0;
            position: absolute;
            top: 100%;
            left: -50%;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            min-width: 200px;
            z-index: 1000;
        }
        .nav-item:hover > .sub-menu {
            display: block;
        }
        .nav-link {
            color: #fff;
            text-decoration: none;
            padding: 10px 20px;
            display: block;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.2);
            transition: background 0.3s ease;
            font-family: Arial, sans-serif;
            font-size: 14px;
            white-space: nowrap;
        }
        .nav-link:hover {
            background: rgba(255, 255, 255, 0.4);
        }
        .nav-link.active {
            background: #fff;
            color: #6b48ff;
            font-weight: bold;
        }
        .nav-item .sub-menu .nav-item {
            margin: 5px 0;
        }
        .nav-item .sub-menu .nav-link {
            color: #333;
            background: #898AC4;
        }
        .nav-item .sub-menu .nav-link:hover {
            background: #FFC107;
        }
        .nav-item .sub-menu .nav-item .sub-menu {
            top: 0;
            left: 100%;
        }
        .fab {
            margin-right: 8px;
        }



    </style>

    <script>

    </script>
</div>
