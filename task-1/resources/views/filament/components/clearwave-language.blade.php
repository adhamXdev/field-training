
@php
    $panelLang = session('clearwave_panel_language', 'en');
    $nextLang = $panelLang === 'ar' ? 'en' : 'ar';
@endphp

<form action="{{ route('clearwave.panel.language') }}" method="POST">
    @csrf

    <input
        type="hidden"
        name="language"
        value="{{ $nextLang }}"
    >

    <button
        type="submit"
        title="{{ $nextLang === 'ar' ? 'Switch to Arabic' : 'Switch to English' }}"
        style="
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 13px;
            background: #1A7A6E;
            border: 1px solid #2A9D8F;
            border-radius: 9px;
            color: white;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        "
    >
        <img
            src="{{ asset('icons/globe.svg') }}"
            alt=""
            width="18"
            height="18"
        >

        <span>
            {{ $nextLang === 'ar' ? 'العربية' : 'English' }}
        </span>
    </button>
</form>
