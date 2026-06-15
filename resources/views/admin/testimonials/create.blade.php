@extends('admin.layout')

@section('page-title', 'Adaug Recenzie')

@section('content')
<style>
    /* Custom Event Type Dropdown */
    .event-type-dropdown {
        position: relative;
        width: 100%;
    }

    .event-type-trigger {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 14px;
        background: #fefdfb;
        border: 1px solid rgba(210, 172, 121, 0.16);
        border-radius: 10px;
        font-size: 13px;
        font-weight: 500;
        color: #5f4738;
        cursor: pointer;
        transition: all 0.2s ease;
        box-sizing: border-box;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
    }

    .event-type-trigger:hover {
        border-color: rgba(210, 172, 121, 0.28);
        background: rgba(242, 232, 212, 0.4);
    }

    .event-type-trigger:focus {
        outline: none;
        border-color: rgba(210, 172, 121, 0.4);
        box-shadow: 0 0 0 3px rgba(210, 172, 121, 0.1);
    }

    .event-type-trigger[aria-expanded="true"] {
        border-color: rgba(210, 172, 121, 0.3);
        background: rgba(242, 232, 212, 0.5);
    }

    .event-type-trigger[aria-expanded="true"] .dropdown-icon {
        transform: rotate(180deg);
    }

    .event-type-value {
        flex: 1;
        text-align: left;
    }

    .dropdown-icon {
        color: #8a6b4c;
        margin-left: 8px;
        flex-shrink: 0;
        transition: transform 0.2s ease;
    }

    .event-type-menu {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        right: 0;
        z-index: 50;
        width: 100%;
        max-width: 100%;
        background: #fefdfb;
        border: 1px solid rgba(210, 172, 121, 0.18);
        border-radius: 10px;
        box-shadow: 0 8px 20px rgba(45, 28, 15, 0.1);
        display: none;
        flex-direction: column;
        overflow: hidden;
        box-sizing: border-box;
    }

    .event-type-menu.open {
        display: flex;
    }

    .event-type-option {
        padding: 12px 14px;
        font-size: 13px;
        color: #5f4738;
        cursor: pointer;
        transition: all 0.15s ease;
        border-bottom: 1px solid rgba(210, 172, 121, 0.08);
    }

    .event-type-option:last-child {
        border-bottom: none;
    }

    .event-type-option:hover {
        background: rgba(242, 232, 212, 0.6);
    }

    .event-type-option.selected {
        background: rgba(210, 172, 121, 0.15);
        color: #3d2817;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .event-type-menu {
            max-height: 280px;
            overflow-y: auto;
        }
    }
</style>
<div class="testimonial-form-card">
    <div class="testimonial-form-header">
        <span class="section-pill">Adaugă Recenzie</span>
        <h2>Formular Recenzie</h2>
        <p>Completează datele clientului și opțiunile de eveniment pentru a publica o recenzie premium în site.</p>
    </div>

    <form action="{{ route('admin.testimonials.store') }}" method="POST">
        @csrf

        <div class="testimonial-form-grid">
            <div class="form-group">
                <label for="name">Nume Client</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Ex: Maria Popescu" required>
            </div>

            <div class="form-group">
                <label for="event_type">Tip Eveniment</label>
                <div class="event-type-dropdown" id="eventTypeContainer">
                    <button type="button" class="event-type-trigger" id="eventTypeTrigger" aria-haspopup="listbox" aria-expanded="false">
                        <span class="event-type-value">Alege tipul evenimentului</span>
                        <svg class="dropdown-icon" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 6L8 10L12 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <div class="event-type-menu" id="eventTypeMenu" role="listbox">
                        <div class="event-type-option" data-value="">Alege tipul evenimentului</div>
                        <div class="event-type-option" data-value="Nuntă">Nuntă</div>
                        <div class="event-type-option" data-value="Cumetrie">Cumetrie</div>
                        <div class="event-type-option" data-value="Petrecere privată">Petrecere privată</div>
                        <div class="event-type-option" data-value="Corporate">Corporate</div>
                        <div class="event-type-option" data-value="Sesiune foto">Sesiune foto</div>
                        <div class="event-type-option" data-value="Altul">Altul</div>
                    </div>
                </div>
                <input type="hidden" name="event_type" id="event_type" value="{{ old('event_type', '') }}" required>
            </div>

            <div class="form-group form-group-full">
                <label for="text">Text Recenzie</label>
                <textarea name="text" id="text" maxlength="600" placeholder="Scrie aici recenzia clientului..." required>{{ old('text') }}</textarea>
                <span class="char-counter" id="textCounter">0/600</span>
            </div>

            <div class="form-group form-group-full">
                <div class="status-toggle-row">
                    <label class="switch">
                        <input type="checkbox" name="status" id="status" value="1" checked>
                        <span class="slider"></span>
                    </label>
                    <span class="status-toggle-text">Activ (Afișează pe site)</span>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-success">✅ Salvează</button>
            <a href="{{ route('admin.testimonials.index') }}" class="btn btn-danger">❌ Anulează</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
    // Event Type Dropdown Logic
    function initEventTypeDropdown() {
        const container = document.getElementById('eventTypeContainer');
        const trigger = document.getElementById('eventTypeTrigger');
        const menu = document.getElementById('eventTypeMenu');
        const options = document.querySelectorAll('.event-type-option');
        const hidden = document.getElementById('event_type');
        const valueDisplay = document.querySelector('.event-type-value');

        if (!trigger || !menu || !container) return;

        // Set initial value
        if (hidden.value) {
            const selectedOption = Array.from(options).find(opt => opt.getAttribute('data-value') === hidden.value);
            if (selectedOption) {
                valueDisplay.textContent = selectedOption.textContent;
                selectedOption.classList.add('selected');
            }
        }

        // Toggle dropdown
        trigger.addEventListener('click', (e) => {
            e.preventDefault();
            const isOpen = menu.classList.contains('open');
            menu.classList.toggle('open');
            trigger.setAttribute('aria-expanded', !isOpen);
        });

        // Select option
        options.forEach(option => {
            option.addEventListener('click', (e) => {
                e.preventDefault();
                const value = option.getAttribute('data-value');
                const text = option.textContent;

                // Update hidden input
                hidden.value = value;

                // Update display
                valueDisplay.textContent = text;

                // Update selected state
                options.forEach(opt => opt.classList.remove('selected'));
                option.classList.add('selected');

                // Close menu
                menu.classList.remove('open');
                trigger.setAttribute('aria-expanded', 'false');
            });
        });

        // Close on click outside
        document.addEventListener('click', (e) => {
            if (!container.contains(e.target)) {
                menu.classList.remove('open');
                trigger.setAttribute('aria-expanded', 'false');
            }
        });

        // Close on escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && menu.classList.contains('open')) {
                menu.classList.remove('open');
                trigger.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initEventTypeDropdown);
    } else {
        initEventTypeDropdown();
    }

    // Existing character counter
    const textAreaCreate = document.getElementById('text');
    const counterCreate = document.getElementById('textCounter');

    function updateCounterCreate() {
        if (!textAreaCreate || !counterCreate) return;
        const length = textAreaCreate.value.length;
        counterCreate.textContent = `${length}/600`;
    }

    if (textAreaCreate) {
        updateCounterCreate();
        textAreaCreate.addEventListener('input', updateCounterCreate);
    }
</script>
@endpush
@endsection
