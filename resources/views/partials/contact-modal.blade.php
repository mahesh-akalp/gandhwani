<div class="modal" id="contactModal" hidden>
    <div class="modal-bg" data-close-contact></div>
    <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="cm-title">
        <button class="modal-x" data-close-contact aria-label="Close">×</button>

        <aside class="cm-side">
            <h3 id="cm-title"><span data-contact="Contact Us" data-apply="Apply Now">Contact Us</span>
                <small data-contact="संपर्क करें" data-apply="आवेदन करें">संपर्क करें</small></h3>
            <p data-contact="अपनी जानकारी भेजिए, हमारी टीम आपसे जल्द संपर्क करेगी। Share your details and our team will get back to you."
               data-apply="अपनी थीम चुनिए, वीडियो का लिंक जोड़िए और आवेदन भेज दीजिए। Pick a theme, add your video link and apply.">अपनी जानकारी भेजिए, हमारी टीम आपसे जल्द संपर्क करेगी। Share your details and our team will get back to you.</p>
            <ul>
                <li>Quick – takes under a minute</li>
                <li data-contact="Only name, mobile and address are required" data-apply="Video must be on a public Instagram, Facebook or X account">Only name, mobile and address are required</li>
                <li data-contact="Add your video or profile links (optional)" data-apply="Top 50 win ₹1,000 – ₹10,000">Add your video or profile links (optional)</li>
            </ul>
            <div class="cm-date">Last date to apply<b>23 जनवरी 2027</b></div>
        </aside>

        <div class="cm-main">
            <div id="cm-form-wrap">
                <h4 data-contact="Your details" data-apply="Your application">Your details</h4>
                <p class="sub">* required fields</p>
                <form id="contactForm" novalidate data-action="{{ route('contact.store') }}">
                    @csrf
                    <input type="hidden" name="type" id="f-type" value="contact">

                    <div class="fld">
                        <label for="f-name">Name <i>*</i> <small>नाम</small></label>
                        <div class="inp">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                            <input id="f-name" type="text" name="name" maxlength="150" placeholder="Your full name" required autocomplete="name">
                        </div>
                        <em class="err" data-err="name"></em>
                    </div>

                    <div class="fld">
                        <label for="f-mobile">Mobile <i>*</i> <small>मोबाइल</small></label>
                        <div class="inp">
                            <svg viewBox="0 0 24 24"><rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/></svg>
                            <input id="f-mobile" type="tel" name="mobile" inputmode="numeric" maxlength="14" placeholder="10-digit mobile number" required autocomplete="tel">
                        </div>
                        <em class="err" data-err="mobile"></em>
                    </div>

                    <div class="fld">
                        <label for="f-address">Address <i>*</i> <small>पता</small></label>
                        <div class="inp">
                            <svg viewBox="0 0 24 24"><path d="M12 21s7-6 7-11a7 7 0 1 0-14 0c0 5 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                            <textarea id="f-address" name="address" rows="2" maxlength="1000" placeholder="Village / city, district" required autocomplete="street-address"></textarea>
                        </div>
                        <em class="err" data-err="address"></em>
                    </div>

                    <div class="fld">
                        <label for="f-email">Email <small>(optional)</small></label>
                        <div class="inp">
                            <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
                            <input id="f-email" type="email" name="email" maxlength="190" placeholder="you@example.com" autocomplete="email">
                        </div>
                        <em class="err" data-err="email"></em>
                    </div>

                    {{-- Apply-only fields --}}
                    <div class="apply-only" hidden>
                        <div class="fld">
                            <label for="f-theme">Theme <i>*</i> <small>विषय</small></label>
                            <div class="inp sel">
                                <svg viewBox="0 0 24 24"><path d="M12 3l2.6 5.6 6.1.7-4.5 4.2 1.2 6L12 16.5 6.6 19.5l1.2-6L3.3 9.3l6.1-.7z"/></svg>
                                <select id="f-theme" name="theme">
                                    <option value="">Choose a theme</option>
                                    @foreach(config('contest.themes') as [$hi, $en])
                                        <option value="{{ $hi }}">{{ $hi }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <em class="err" data-err="theme"></em>
                        </div>
                        <div class="fld">
                            <label for="f-format">Video format <i>*</i> <small>फॉर्मेट</small></label>
                            <div class="inp sel">
                                <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M10 9.5v5l4.5-2.5z"/></svg>
                                <select id="f-format" name="format">
                                    <option value="">Choose a format</option>
                                    @foreach(config('contest.formats') as [$ic, $en, $hi])
                                        <option value="{{ $en }}">{{ $en }} – {{ $hi }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <em class="err" data-err="format"></em>
                        </div>
                    </div>

                    <div class="links-box">
                        <label><span data-contact="Video / Profile Links (optional)" data-apply="Video Link * (Instagram / Facebook / X)">Video / Profile Links (optional)</span></label>
                        <div id="urlList">
                            <div class="url-row">
                                <div class="inp">
                                    <svg viewBox="0 0 24 24"><path d="M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1"/><path d="M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1-1"/></svg>
                                    <input type="url" name="urls[]" placeholder="https://instagram.com/...">
                                </div>
                                <button type="button" class="rm" aria-label="Remove link">×</button>
                            </div>
                        </div>
                        <em class="err" data-err="urls" style="display:block"></em>
                        <button type="button" id="addUrl">+ Add another link</button>
                    </div>

                    <button type="submit" class="btn btn-primary cm-send" id="cmSubmit"
                            data-contact="Send Message" data-apply="Submit Application">Send Message</button>
                    <p class="form-msg err" id="cmError" hidden></p>
                </form>
            </div>

            <div id="cm-success" hidden>
                <svg class="tick" viewBox="0 0 80 80"><circle cx="40" cy="40" r="36"/><path d="M24 41l11 11 21-24"/></svg>
                <h4 id="cm-success-text"></h4>
                <button class="btn btn-primary" data-close-contact style="margin-top:14px">Close</button>
            </div>
        </div>
    </div>
</div>
