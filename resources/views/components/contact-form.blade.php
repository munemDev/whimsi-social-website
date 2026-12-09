@props(['id' => 'inquiry', 'source' => null])
@php $budgets = content('form.budgets'); @endphp
<div {{ $attributes->merge(['class' => 'form-card']) }}>
    @if (session('inquiry_success'))
        <div class="form-status form-status--success" role="status" tabindex="-1" data-autofocus>
            <h3>{{ content('form.success_title') }}</h3>
            <p>{{ content('form.success_body') }}</p>
        </div>
    @else
    <form class="form" method="POST" action="{{ route('inquiries.store') }}" novalidate data-inquiry-form id="{{ $id }}">
        @csrf
        <input type="hidden" name="source_page" value="{{ $source ?? request()->path() }}">

        <div class="form__status" role="alert" aria-live="assertive" data-form-status @if(! session('inquiry_error')) hidden @endif>
            {{ session('inquiry_error') }}
        </div>

        <div class="form__row">
            <div class="field">
                <label for="{{ $id }}-first">First name <abbr title="required">*</abbr></label>
                <input id="{{ $id }}-first" name="first_name" type="text" autocomplete="given-name" required maxlength="80" placeholder="Jordan" value="{{ old('first_name') }}" @error('first_name') aria-invalid="true" @enderror aria-describedby="{{ $id }}-first-err">
                <p class="field__error" id="{{ $id }}-first-err" data-error-for="first_name">@error('first_name'){{ $message }}@enderror</p>
            </div>
            <div class="field">
                <label for="{{ $id }}-last">Last name <abbr title="required">*</abbr></label>
                <input id="{{ $id }}-last" name="last_name" type="text" autocomplete="family-name" required maxlength="80" placeholder="Rivera" value="{{ old('last_name') }}" @error('last_name') aria-invalid="true" @enderror aria-describedby="{{ $id }}-last-err">
                <p class="field__error" id="{{ $id }}-last-err" data-error-for="last_name">@error('last_name'){{ $message }}@enderror</p>
            </div>
        </div>

        <div class="field">
            <label for="{{ $id }}-email">Email <abbr title="required">*</abbr></label>
            <input id="{{ $id }}-email" name="email" type="email" autocomplete="email" required placeholder="you@brand.com" value="{{ old('email') }}" @error('email') aria-invalid="true" @enderror aria-describedby="{{ $id }}-email-err">
            <p class="field__error" id="{{ $id }}-email-err" data-error-for="email">@error('email'){{ $message }}@enderror</p>
        </div>

        <div class="form__row">
            <div class="field">
                <label for="{{ $id }}-company">Company</label>
                <input id="{{ $id }}-company" name="company" type="text" autocomplete="organization" maxlength="150" placeholder="Brand name" value="{{ old('company') }}">
                <p class="field__error" data-error-for="company">@error('company'){{ $message }}@enderror</p>
            </div>
            <div class="field">
                <label for="{{ $id }}-phone">Phone</label>
                <input id="{{ $id }}-phone" name="phone" type="tel" autocomplete="tel" maxlength="40" placeholder="Optional" value="{{ old('phone') }}" aria-describedby="{{ $id }}-phone-err">
                <p class="field__error" id="{{ $id }}-phone-err" data-error-for="phone">@error('phone'){{ $message }}@enderror</p>
            </div>
        </div>

        <div class="field">
            <label for="{{ $id }}-website">Website address</label>
            <input id="{{ $id }}-website" name="website" type="text" inputmode="url" autocomplete="url" placeholder="brand.com" value="{{ old('website') }}" aria-describedby="{{ $id }}-website-err">
            <p class="field__error" id="{{ $id }}-website-err" data-error-for="website">@error('website'){{ $message }}@enderror</p>
        </div>

        <fieldset class="field field--pills" aria-describedby="{{ $id }}-budget-err">
            <legend>Monthly budget <abbr title="required">*</abbr></legend>
            <div class="pills">
                @foreach ($budgets as $value => $label)
                    <label class="pill">
                        <input type="radio" name="budget" value="{{ $value }}" required @checked(old('budget') === $value)>
                        <span>{{ $label }}</span>
                    </label>
                @endforeach
            </div>
            <p class="field__error" id="{{ $id }}-budget-err" data-error-for="budget">@error('budget'){{ $message }}@enderror</p>
        </fieldset>

        <div class="field">
            <label for="{{ $id }}-service">Which service are you most interested in?</label>
            <div class="select">
                <select id="{{ $id }}-service" name="service">
                    <option value="">Not sure yet / a mix</option>
                    @foreach ($navServices as $svc)
                        <option value="{{ $svc->slug }}" @selected(old('service') === $svc->slug)>{{ $svc->nav_title }}</option>
                    @endforeach
                </select>
                <x-icon name="chevron-down" size="18" />
            </div>
        </div>

        <div class="field">
            <label for="{{ $id }}-message">What are you looking for?</label>
            <textarea id="{{ $id }}-message" name="message" rows="5" maxlength="5000" placeholder="Tell us what you would like help with and where social feels stuck today.">{{ old('message') }}</textarea>
            <p class="field__error" data-error-for="message">@error('message'){{ $message }}@enderror</p>
        </div>

        {{-- Honeypot (hidden from people and assistive tech) --}}
        <div class="hp" aria-hidden="true">
            <label for="{{ $id }}-company-url">Company URL</label>
            <input id="{{ $id }}-company-url" name="company_url" type="text" tabindex="-1" autocomplete="off">
        </div>

        <div class="field field--check">
            <label class="check">
                <input type="checkbox" name="consent" value="1" required @checked(old('consent')) aria-describedby="{{ $id }}-consent-err">
                <span>I agree to the <a href="{{ route('privacy') }}">privacy policy</a> and to being contacted about my inquiry.</span>
            </label>
            <p class="field__error" id="{{ $id }}-consent-err" data-error-for="consent">@error('consent'){{ $message }}@enderror</p>
        </div>

        <x-button type="submit" variant="accent" data-submit>{{ content('form.submit') }}</x-button>
    </form>
    <div class="form-status form-status--success" role="status" tabindex="-1" data-form-success hidden>
        <h3>{{ content('form.success_title') }}</h3>
        <p>{{ content('form.success_body') }}</p>
    </div>
    @endif
</div>
