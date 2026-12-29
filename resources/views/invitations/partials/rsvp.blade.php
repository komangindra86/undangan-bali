{{-- Guests answer whether they will come and leave a wish. Custom orders only; a premium design's sample shows it as a
     demonstration that saves nothing. Designs may recolour it with the --rv-* properties. --}}
@if ($invitation->showsRsvp($isPreview ?? false))
@php
    $rsvpSample = $isPreview ?? false;
    $rsvpOpen = $rsvpSample || $invitation->acceptsRsvp();
    $rsvpGuest = request()->query('to');
    $rsvpGuest = is_scalar($rsvpGuest) ? Illuminate\Support\Str::limit(trim(strip_tags((string) $rsvpGuest)), 60, '') : '';
    $rsvpFirst = $rsvpSample ? [
        'data' => [
            ['name' => 'Gede Arya & keluarga', 'coming' => true, 'message' => 'Rahajeng nganten! Semoga langgeng dan selalu dalam lindungan Ida Sang Hyang Widhi Wasa.', 'when' => 'Contoh ucapan'],
            ['name' => 'Komang Sri', 'coming' => true, 'message' => "Akhirnya hari yang ditunggu tiba juga.\nSampai jumpa di Ubud!", 'when' => 'Contoh ucapan'],
            ['name' => 'Bli Putu', 'coming' => false, 'message' => 'Maaf belum bisa hadir. Doa terbaik untuk kalian berdua.', 'when' => 'Contoh ucapan'],
        ],
        'total' => 3, 'page' => 1, 'more' => false,
    ] : $invitation->rsvpWishes();
@endphp
<style>
    .rv { padding: 64px 22px 24px; text-align: center; }
    .rv *, .rv *::before { box-sizing: border-box; }
    .rv-card { background: var(--rv-card, #fffdf8); border-radius: var(--rv-radius, 26px); box-shadow: 0 16px 46px #00000018; color: var(--rv-ink, #392d22); font: 400 14px/1.6 var(--rv-body, Arial, sans-serif); margin: 0 auto; max-width: 480px; padding: 32px 22px; text-align: left; }
    .rv .rv-card .rv-label { color: var(--rv-accent, #86622c); font: 700 11px/1.5 var(--rv-body, Arial, sans-serif); letter-spacing: .3em; margin: 0 0 12px; text-align: center; text-transform: uppercase; }
    .rv .rv-card .rv-title { color: var(--rv-ink, #392d22); font: 400 30px/1.2 var(--rv-display, Georgia, serif); letter-spacing: normal; margin: 0 0 10px; text-align: center; text-transform: none; }
    .rv .rv-card .rv-note { color: var(--rv-muted, #6d6154); font-size: 14px; line-height: 1.65; margin: 0 0 24px; text-align: center; }
    .rv-card fieldset { border: 0; margin: 0 0 16px; min-width: 0; padding: 0; }
    .rv-name { color: var(--rv-ink, #392d22); display: block; font-size: 13px; font-weight: 700; margin: 0 0 7px; padding: 0; }
    .rv-field { display: block; margin: 0 0 16px; }
    .rv-input { background: var(--rv-field, #fff); border: 1px solid var(--rv-line, #dccfb6); border-radius: var(--rv-radius-small, 12px); color: var(--rv-ink, #392d22); font: 400 16px/1.4 var(--rv-body, Arial, sans-serif); min-height: 48px; padding: 12px 13px; width: 100%; }
    .rv-input::placeholder { color: var(--rv-muted, #6d6154); opacity: .8; }
    textarea.rv-input { min-height: 96px; resize: vertical; }
    .rv-choices { display: grid; gap: 8px; grid-template-columns: repeat(3, 1fr); }
    .rv-choices label { cursor: pointer; position: relative; }
    .rv-choices input { height: 100%; inset: 0; margin: 0; opacity: 0; position: absolute; width: 100%; }
    .rv-choices span { align-items: center; background: var(--rv-field, #fff); border: 1px solid var(--rv-line, #dccfb6); border-radius: var(--rv-radius-small, 12px); display: flex; font-size: 13px; font-weight: 700; justify-content: center; line-height: 1.25; min-height: 48px; padding: 6px; text-align: center; transition: background .2s ease, color .2s ease; }
    .rv-choices input:checked + span { background: var(--rv-accent, #86622c); border-color: var(--rv-accent, #86622c); color: var(--rv-on-accent, #fff); }
    .rv-choices input:focus-visible + span, .rv-card button:focus-visible, .rv-input:focus-visible { outline: 3px solid var(--rv-accent, #86622c); outline-offset: 2px; }
    .rv-party { align-items: center; display: flex; gap: 12px; }
    .rv-party[hidden] { display: none; }
    .rv-party .rv-name { flex: 1; margin: 0; }
    .rv-party output { font-size: 19px; font-weight: 700; min-width: 26px; text-align: center; }
    .rv-step { background: var(--rv-field, #fff); border: 1px solid var(--rv-line, #dccfb6); border-radius: 50%; color: var(--rv-ink, #392d22); cursor: pointer; font: 400 22px/1 Arial, sans-serif; height: 44px; padding: 0; width: 44px; }
    .rv-send, .rv-more { border-radius: var(--rv-radius-small, 999px); cursor: pointer; font: 700 14px/1.2 var(--rv-body, Arial, sans-serif); min-height: 50px; padding: 14px 20px; width: 100%; }
    .rv-send { background: var(--rv-accent, #86622c); border: 0; color: var(--rv-on-accent, #fff); }
    .rv-more { background: none; border: 1px solid var(--rv-accent, #86622c); color: var(--rv-accent, #86622c); margin-top: 18px; }
    .rv-card button:disabled { cursor: wait; opacity: .6; }
    .rv .rv-card .rv-small { color: var(--rv-muted, #6d6154); font-size: 12px; line-height: 1.6; margin: 12px 0 0; text-align: center; }
    .rv .rv-card .rv-result { background: var(--rv-soft, #f5eedf); border-radius: var(--rv-radius-small, 12px); color: var(--rv-ink, #392d22); font-size: 14px; line-height: 1.55; margin: 16px 0 0; padding: 12px 14px; text-align: center; }
    .rv .rv-card .rv-result.is-error { background: #fbe9e6; color: #8d2f28; }
    .rv .rv-card .rv-result[hidden], .rv-more[hidden], .rv-wishes[hidden] { display: none; }
    .rv-wishes { border-top: 1px solid var(--rv-line, #dccfb6); margin-top: 28px; padding-top: 22px; }
    .rv .rv-card .rv-wishes h3 { color: var(--rv-ink, #392d22); font: 400 20px/1.3 var(--rv-display, Georgia, serif); margin: 0; text-align: center; }
    .rv-wishes ul { list-style: none; margin: 6px 0 0; padding: 0; }
    .rv-wishes li { border-bottom: 1px solid var(--rv-line, #dccfb6); padding: 16px 0; }
    .rv-wishes li:last-child { border-bottom: 0; }
    .rv-who { align-items: center; display: flex; flex-wrap: wrap; gap: 4px 9px; }
    .rv-who strong { font-size: 15px; overflow-wrap: anywhere; }
    .rv-who em { background: var(--rv-soft, #f5eedf); border-radius: 999px; color: var(--rv-accent, #86622c); font-size: 11px; font-style: normal; font-weight: 700; padding: 2px 9px; }
    .rv .rv-wishes li p { color: var(--rv-ink, #392d22); font-size: 14px; line-height: 1.6; margin: 6px 0 0; overflow-wrap: anywhere; white-space: pre-line; }
    .rv .rv-wishes li small { color: var(--rv-muted, #6d6154); display: block; font-size: 12px; margin-top: 5px; }
    .rv-trap { height: 0; left: -9999px; overflow: hidden; position: absolute; width: 0; }
</style>
<section class="rv" id="rsvp" aria-label="Konfirmasi kehadiran" data-rsvp
    data-url="{{ $rsvpSample ? '' : url('/api/public/invitations/'.$invitation->slug.'/rsvp') }}"
    data-store="rsvp-{{ $invitation->slug }}">
    <div class="rv-card">
        <p class="rv-label">RSVP</p>
        <h2 class="rv-title">Konfirmasi kehadiran</h2>
        @if ($rsvpOpen)
            <p class="rv-note">Kabar dari Anda membantu kami menyiapkan tempat dan hidangan.</p>
            <form data-rsvp-form>
                <label class="rv-field">
                    <span class="rv-name">Nama</span>
                    <input class="rv-input" name="guest_name" required minlength="2" maxlength="60" autocomplete="name" value="{{ $rsvpGuest }}" placeholder="Nama Anda">
                </label>
                <fieldset>
                    <legend class="rv-name">Apakah Anda akan hadir?</legend>
                    <div class="rv-choices">
                        <label><input type="radio" name="attendance" value="hadir" required><span>Hadir</span></label>
                        <label><input type="radio" name="attendance" value="tidak"><span>Berhalangan</span></label>
                        <label><input type="radio" name="attendance" value="ragu"><span>Belum pasti</span></label>
                    </div>
                </fieldset>
                <div class="rv-field rv-party" data-rsvp-party hidden>
                    <span class="rv-name" id="rv-party-label">Datang berapa orang?</span>
                    <button class="rv-step" type="button" data-step="-1" aria-label="Kurangi">&minus;</button>
                    <output aria-live="polite" aria-labelledby="rv-party-label" data-rsvp-count>1</output>
                    <button class="rv-step" type="button" data-step="1" aria-label="Tambah">+</button>
                </div>
                <label class="rv-field">
                    <span class="rv-name">Ucapan dan doa (opsional)</span>
                    <textarea class="rv-input" name="message" maxlength="500" placeholder="{{ $invitation->gift_message_placeholder }}"></textarea>
                </label>
                <div class="rv-trap" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></div>
                <button class="rv-send" type="submit" data-rsvp-send>Kirim</button>
                <p class="rv-result" data-rsvp-result role="status" hidden></p>
                <p class="rv-small">Nama dan ucapan tampil di halaman ini. Jumlah orang hanya dilihat pemilik undangan.</p>
            </form>
        @else
            <p class="rv-note" style="margin-bottom: 0">Acara sudah berlangsung. Terima kasih atas doa dan kehadiran Anda.</p>
        @endif
        <div class="rv-wishes" data-rsvp-wishes hidden>
            <h3><span data-rsvp-total></span> ucapan untuk {{ $invitation->display_name }}</h3>
            <ul data-rsvp-list></ul>
            <button class="rv-more" type="button" data-rsvp-more hidden>Lihat ucapan lainnya</button>
        </div>
    </div>
</section>
<script>
    (() => {
        const root = document.querySelector('[data-rsvp]');
        const url = root.dataset.url;
        const find = (name) => root.querySelector(`[data-rsvp-${name}]`);
        const list = find('list');
        let page = 1;

        // Everything a guest wrote is placed as text, never as HTML.
        const element = (tag, text) => {
            const made = document.createElement(tag);
            made.textContent = text;
            return made;
        };
        const show = (wishes, fresh) => {
            if (fresh) list.replaceChildren();
            wishes.data.forEach((wish) => {
                const item = document.createElement('li');
                const who = document.createElement('div');
                who.className = 'rv-who';
                who.append(element('strong', wish.name));
                if (wish.coming) who.append(element('em', 'Hadir'));
                item.append(who, element('p', wish.message), element('small', wish.when));
                list.append(item);
            });
            page = wishes.page;
            find('total').textContent = wishes.total;
            find('wishes').hidden = wishes.total === 0;
            find('more').hidden = !wishes.more;
        };
        show({{ Illuminate\Support\Js::from($rsvpFirst) }}, true);

        const request = async (address, options = {}) => {
            const response = await fetch(address, { ...options, headers: { Accept: 'application/json', 'Content-Type': 'application/json' } });
            const body = await response.json().catch(() => ({}));
            if (response.ok) return body;
            if (response.status === 429) throw new Error('Sedang ramai. Tunggu satu menit lalu coba lagi.');
            throw new Error(body.errors ? Object.values(body.errors).flat()[0] : body.message || 'Belum terkirim. Periksa sambungan internet lalu coba lagi.');
        };

        find('more').addEventListener('click', async (event) => {
            const button = event.currentTarget;
            button.disabled = true;
            try { show(await request(`${url}?page=${page + 1}`), false); } catch { /* the button stays for another try */ }
            button.disabled = false;
        });

        const form = find('form');
        if (!form) return;
        const result = find('result');
        const send = find('send');
        const count = find('count');
        const say = (text, failed = false) => {
            result.textContent = text.charAt(0).toUpperCase() + text.slice(1);
            result.classList.toggle('is-error', failed);
            result.hidden = false;
        };
        const party = () => { find('party').hidden = form.elements.attendance.value !== 'hadir'; };
        form.addEventListener('change', party);
        root.querySelectorAll('[data-step]').forEach((button) => button.addEventListener('click', () => {
            count.textContent = Math.min({{ App\Models\InvitationRsvp::MAX_PARTY }}, Math.max(1, Number(count.textContent) + Number(button.dataset.step)));
        }));

        // The answer is remembered on this phone, so the guest can come back and change it.
        const remembered = (() => { try { return JSON.parse(localStorage.getItem(root.dataset.store)) || {}; } catch { return {}; } })();
        const key = remembered.guest_key || [...crypto.getRandomValues(new Uint8Array(16))].map((byte) => byte.toString(16).padStart(2, '0')).join('');
        if (url && remembered.guest_key) {
            form.elements.guest_name.value = remembered.guest_name;
            form.elements.attendance.value = remembered.attendance;
            form.elements.message.value = remembered.message || '';
            count.textContent = remembered.party_size || 1;
            send.textContent = 'Perbarui jawaban';
            say('Anda sudah mengisi. Jawaban masih bisa diubah.');
        }
        party();

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const answer = {
                guest_key: key,
                guest_name: form.elements.guest_name.value.trim(),
                attendance: form.elements.attendance.value,
                party_size: form.elements.attendance.value === 'hadir' ? Number(count.textContent) : null,
                message: form.elements.message.value.trim() || null,
            };
            if (!url) return say('Ini hanya contoh, jawaban tidak disimpan.');
            send.disabled = true;
            try {
                show(await request(url, { method: 'POST', body: JSON.stringify({ ...answer, website: form.elements.website.value }) }), true);
                try { localStorage.setItem(root.dataset.store, JSON.stringify(answer)); } catch { /* private browsing: nothing to remember */ }
                send.textContent = 'Perbarui jawaban';
                say(answer.attendance === 'hadir' ? 'Terima kasih, sampai jumpa di hari bahagia kami!' : 'Terima kasih atas kabar dan doanya.');
            } catch (problem) {
                say(problem.message, true);
            }
            send.disabled = false;
        });
    })();
</script>
@endif
