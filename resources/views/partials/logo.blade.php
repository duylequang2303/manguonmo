@php($light = $light ?? false)

<span class="brand-logo {{ $light ? 'is-light' : '' }}">
    <span class="brand-mark" aria-hidden="true">
        <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
            <path d="M10.4 11.4V9.7a5.6 5.6 0 0 1 11.2 0v1.7" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/>
            <path d="M7.3 11.4h17.4a1.7 1.7 0 0 1 1.69 1.53l1.03 10.7a2.9 2.9 0 0 1-2.89 3.17H7.47a2.9 2.9 0 0 1-2.89-3.17l1.03-10.7a1.7 1.7 0 0 1 1.69-1.53Z" stroke="currentColor" stroke-width="2.6" stroke-linejoin="round"/>
        </svg>
    </span>
    <span class="brand-word">Shop<em>Online</em></span>
</span>
