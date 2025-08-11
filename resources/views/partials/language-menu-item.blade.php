@php
    $margin = 2 * $level; // Indentation based on nesting level
@endphp
<li class="nav-item" style="margin-left: {{ $margin }}px;">
    <a class="nav-link menu-item px-4 py-3 {{ $selectedLanguage == $language->id ? 'active' : '' }}"
       href="#"
       wire:click.prevent="$dispatch('editLanguage', { id: {{ $language->id }} })"
       data-bs-toggle="tooltip"
       title="{{ $language->name }}">
        {{ $language->name }}
    </a>
    @if($language->children->isNotEmpty())
        <!-- Render sub-menu for languages with children -->
        <ul class="sub-menu">
            <!-- Link for the parent language itself (General) -->
            <li class="nav-item" style="margin-left: {{ $margin + 2 }}px;">
                <a class="nav-link {{ $selectedLanguage == $language->id ? 'active' : '' }}"
                   href="#"
                   wire:click.prevent="$dispatch('editLanguage', { id: {{ $language->id }} })">
                    {{ $language->name }} (General)
                </a>
            </li>
            <!-- Recursively render children -->
            @foreach($language->children as $child)
                @include('partials.language-menu-item', ['language' => $child, 'level' => $level + 1])
            @endforeach
        </ul>
    @endif
</li>
