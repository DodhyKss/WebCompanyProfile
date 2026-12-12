<section class="contact-section section-pad" id="contact" aria-labelledby="contact-title">
    <div class="site-container contact-grid">
        <div class="contact-intro">
            <p class="eyebrow"><span aria-hidden="true">05 /</span> {{ $profileText('contact_badge') }}</p>
            <h2 class="section-title" id="contact-title"><x-profile-text :value="$profileText('contact_heading')" /><span class="contact-title-dot">.</span></h2>
            <p class="contact-description">{{ $profileText('contact_description') }}</p>

            <div class="contact-details">
                @if(!empty($settings['whatsapp_number']))
                    <div><span>WhatsApp</span><a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['whatsapp_number']) }}">{{ $settings['whatsapp_number'] }} ↗</a></div>
                @endif
                @if(!empty($contactInfo['email']))
                    <div>
                        <span>Email</span>
                        <a href="mailto:{{ $contactInfo['email'] }}">{{ $contactInfo['email'] }} <span aria-hidden="true">↗</span></a>
                    </div>
                @endif
                @if(!empty($contactInfo['phone']))
                    <div>
                        <span>Telepon</span>
                        <a href="tel:{{ preg_replace('/[^+0-9]/', '', $contactInfo['phone']) }}">{{ $contactInfo['phone'] }}</a>
                    </div>
                @endif
                @if(!empty($contactInfo['address']))
                    <div>
                        <span>Alamat</span>
                        <p>{{ $contactInfo['address'] }}</p>
                    </div>
                @endif
            </div>

            <div class="contact-signoff" aria-hidden="true">
                <svg viewBox="0 0 100 100" fill="none"><path d="M16 22h61v61M77 22 18 81" stroke="currentColor" stroke-width="3" /></svg>
                <span><x-profile-text :value="$profileText('contact_signoff')" /></span>
            </div>
        </div>

        <form class="contact-form" action="{{ route('contact.submit') }}" method="POST" aria-label="Formulir konsultasi">
            @csrf
            <div class="contact-form-heading">
                <h3>{{ $profileText('contact_form_heading') }}</h3>
                <p>Kolom bertanda <span aria-hidden="true">*</span> wajib diisi.</p>
            </div>

            @if(session('success'))
                <div class="form-notice form-notice-success" role="status" tabindex="-1" id="contact-feedback">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="form-notice form-notice-error" role="alert" tabindex="-1" id="contact-errors">Pesan belum terkirim. Periksa kembali kolom yang ditandai di bawah.</div>
            @endif

            <div class="contact-fields">
                <div class="contact-field">
                    <label for="contact-name">Nama lengkap <span aria-hidden="true">*</span></label>
                    <input type="text" name="name" id="contact-name" value="{{ old('name') }}" placeholder="Nama Anda" autocomplete="name" maxlength="255" required @error('name') aria-invalid="true" aria-describedby="contact-name-error" @enderror>
                    @error('name') <p class="field-error" id="contact-name-error">{{ $message }}</p> @enderror
                </div>
                <div class="contact-field">
                    <label for="contact-email">Alamat email <span aria-hidden="true">*</span></label>
                    <input type="email" name="email" id="contact-email" value="{{ old('email') }}" placeholder="nama@perusahaan.com" autocomplete="email" maxlength="255" required @error('email') aria-invalid="true" aria-describedby="contact-email-error" @enderror>
                    @error('email') <p class="field-error" id="contact-email-error">{{ $message }}</p> @enderror
                </div>
                <div class="contact-field">
                    <label for="contact-phone">Nomor telepon <span class="field-optional">(opsional)</span></label>
                    <input type="tel" name="phone" id="contact-phone" value="{{ old('phone') }}" placeholder="+62" autocomplete="tel" maxlength="50" @error('phone') aria-invalid="true" aria-describedby="contact-phone-error" @enderror>
                    @error('phone') <p class="field-error" id="contact-phone-error">{{ $message }}</p> @enderror
                </div>
                <div class="contact-field">
                    <label for="contact-subject">Saya tertarik dengan</label>
                    <select name="subject" id="contact-subject" @error('subject') aria-invalid="true" aria-describedby="contact-subject-error" @enderror>
                        <option value="">Pilih layanan atau produk</option>
                        @foreach(array_unique(array_merge(['Pengembangan Software', 'Konsultasi IT'], ($portfolioItems ?? collect())->pluck('title')->all(), ['Lainnya'])) as $interest)
                            <option value="{{ $interest }}" @selected(old('subject') === $interest)>{{ $interest }}</option>
                        @endforeach
                    </select>
                    @error('subject') <p class="field-error" id="contact-subject-error">{{ $message }}</p> @enderror
                </div>
                <div class="contact-field contact-field-full">
                    <label for="contact-message">Tentang kebutuhan Anda <span aria-hidden="true">*</span></label>
                    <textarea name="message" id="contact-message" rows="4" maxlength="10000" placeholder="Ceritakan ide, tantangan, atau produk yang ingin Anda diskusikan…" required @error('message') aria-invalid="true" aria-describedby="contact-message-error" @enderror>{{ old('message') }}</textarea>
                    @error('message') <p class="field-error" id="contact-message-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="contact-form-bottom">
                <p>{{ $profileText('contact_form_note') }}</p>
                <button class="button button-primary" type="submit">{{ $profileText('contact_button') }} <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg></button>
            </div>
        </form>
    </div>
</section>
