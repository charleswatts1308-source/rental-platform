{{-- Repair Service flow diagram (Charlie, 29 Nov 2026). Placed in
     content/repair-service.md with [[repair-service-flow]]. Box wording
     lives here (not in the text file) by Charlie's choice; it mirrors the
     page's own words (14 days, silence recorded, dated record).
     Main path runs left-to-right from md up, stacks on a phone. --}}
<style>
    .rs-flow { margin: 1.5rem 0 2rem; }
    .rs-row { display: flex; flex-direction: column; gap: .5rem; }
    .rs-box {
        flex: 1 1 0;
        border: 2px solid #047857;
        border-radius: .5rem;
        padding: .75rem 1rem;
        background: var(--bs-body-bg, #fff);
    }
    .rs-box strong { display: block; margin-bottom: .25rem; }
    .rs-box p { margin: 0; font-size: .95rem; }
    .rs-num {
        display: inline-flex; align-items: center; justify-content: center;
        width: 1.75rem; height: 1.75rem; margin-right: .4rem;
        border-radius: 50%; background: #047857; color: #fff;
        font-size: .9rem; font-weight: 600; vertical-align: middle;
    }
    .rs-arrow { color: #047857; font-size: 1.5rem; line-height: 1; text-align: center; align-self: center; }
    .rs-arrow::before { content: "\2193"; }               /* down arrow */
    .rs-question { text-align: center; font-weight: 600; margin: .75rem 0 .5rem; color: #047857; }
    .rs-branches { display: flex; flex-direction: column; gap: 1rem; }
    .rs-branch { flex: 1 1 0; display: flex; flex-direction: column; gap: .5rem; }
    .rs-yes { border-color: #047857; background: #ecfdf5; }
    .rs-no  { border-color: #b45309; background: #fffbeb; }
    .rs-no + .rs-arrow, .rs-branch-no .rs-arrow { color: #b45309; }
    .rs-yes, .rs-no { color: #212529; }
    .rs-record {
        margin-top: 1rem; padding: .75rem 1rem; text-align: center;
        border-radius: .5rem; background: #047857; color: #fff; font-weight: 600;
    }
    @media (min-width: 768px) {
        .rs-row { flex-direction: row; align-items: stretch; }
        .rs-row > .rs-arrow::before { content: "\2192"; }  /* right arrow */
        .rs-branches { flex-direction: row; }
    }
</style>

<figure class="rs-flow" aria-label="How a repair case runs">
    <div class="rs-row">
        <div class="rs-box">
            <strong><span class="rs-num">1</span>You tell us</strong>
            <p>What needs fixing, and your landlord's contact details.</p>
        </div>
        <div class="rs-arrow" aria-hidden="true"></div>
        <div class="rs-box">
            <strong><span class="rs-num">2</span>We draft the notice</strong>
            <p>A formal repair notice. You check it and send.</p>
        </div>
        <div class="rs-arrow" aria-hidden="true"></div>
        <div class="rs-box">
            <strong><span class="rs-num">3</span>We email your landlord</strong>
            <p>From our mailbox, dated and kept on record.</p>
        </div>
    </div>

    <div class="rs-question">Does your landlord reply?</div>

    <div class="rs-branches">
        <div class="rs-branch">
            <div class="rs-box rs-yes">
                <strong>&#10004; Yes, they reply</strong>
                <p>Send photos, discuss, agree and plan the work.</p>
            </div>
            <div class="rs-arrow" aria-hidden="true"></div>
            <div class="rs-box rs-yes">
                <strong>Repair fixed</strong>
                <p>You close the case.</p>
            </div>
        </div>
        <div class="rs-branch rs-branch-no">
            <div class="rs-box rs-no">
                <strong>&#10006; No reply in 14 days</strong>
                <p>We send reminders, and the silence is recorded.</p>
            </div>
            <div class="rs-arrow" aria-hidden="true"></div>
            <div class="rs-box rs-no">
                <strong>We lay out next steps</strong>
                <p>Your council, and in England the new Landlord Ombudsman.</p>
            </div>
        </div>
    </div>

    <div class="rs-record">Either way, you keep a dated record of everything.</div>
</figure>
