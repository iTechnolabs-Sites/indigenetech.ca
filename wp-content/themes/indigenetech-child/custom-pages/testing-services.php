<?php
/* Template Name: Testing Services */
get_header();
?>

<style>
.ist-page { overflow: hidden; }
.ist-page *, .ist-page *::before, .ist-page *::after { box-sizing: border-box; }
.ist-page .ist-container { width: 100%; max-width: 1230px; margin: 0 auto; padding: 0 15px; }
.ist-page h2, .ist-page h3, .ist-page p { margin: 0; }

/* Section */
.ist-page .ist-services { padding: 65px 0; background: #fff; }
.ist-page .ist-heading { margin: 0 auto 38px; text-align: center; }

.ist-page .ist-heading p {
    margin-top: 18px;
    /* color: #56666a; */
    /* font-size: 18px; */
    /* line-height: 1.7; */
}
.ist-page .ist-list { display: flex; flex-direction: column; gap: 65px; }

/* Card */
.ist-page .ist-card { display: grid; grid-template-columns: 34% minmax(0, 1fr); overflow: hidden; border: 1px solid #d5e9eb; border-radius: 20px; background: #fff; box-shadow: 0 12px 38px rgba(11,46,52,.10); transition: transform .6s ease, box-shadow .6s ease, border-color .6s ease; }

/* Image */
.ist-page .ist-card__img { position: relative; min-height: 285px; overflow: hidden; background: #c9eced; }
.ist-page .ist-card__img img { position: absolute; inset: 0; display: block; width: 100%; height: 100%; max-width: none; object-fit: cover; transition: transform .8s ease; }
.ist-page .ist-card__img::before { content: ""; position: absolute; inset: 0; z-index: 1; background: linear-gradient(20deg, rgba(18,74,83,.92) 0%, rgba(25,94,105,.35) 48%, rgba(25,94,105,0) 75%); opacity: 0; transition: opacity .5s ease; }
.ist-page .ist-card__img::after { content: ""; position: absolute; left: 22px; bottom: 22px; z-index: 2; width: 56px; height: 56px; border-radius: 50%; background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23195e69' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M7 17 17 7M8.5 7H17v8.5'/%3E%3C/svg%3E") center / 24px no-repeat; box-shadow: 0 0 0 8px rgba(255,255,255,.25); opacity: 0; transform: translate(-16px, 16px); transition: opacity .5s ease, transform .5s ease; }

/* Content */
.ist-page .ist-card__body { position: relative; z-index: 0; display: flex; flex-direction: column; justify-content: center; align-items: flex-start; padding: 30px 28px; }
.ist-page .ist-card__body::before { content: ""; position: absolute; inset: 0; z-index: -1; background: linear-gradient(100deg, #fff 20%, #eaf7f8); opacity: 0; transition: opacity .6s ease; }
.ist-page .ist-card h3 { margin-bottom: 12px; color: #0d1415; font-size: 22px; line-height: 1.35; font-weight: 700; transition: color .6s ease; }
.ist-page .ist-card p { margin-bottom: 24px; color: #56666a; font-size: 16px; line-height: 1.7; }

/* Button */
.ist-page .ist-card__btn { display: inline-flex; align-items: center; justify-content: space-between; gap: 20px; min-width: 382px; max-width: 100%; padding: 8px 8px 8px 18px; border: 1px solid #bfe4e6; border-radius: 50px; background: #e6f6f7; color: #195e69; font-size: 15px; font-weight: 600; line-height: 1.35; text-align: left; }
.ist-page .ist-card__btn i { display: flex; flex: 0 0 36px; height: 36px; align-items: center; justify-content: center; border-radius: 50%; background: #195e69; color: #fff; }
.ist-page .ist-card__btn svg { display: block; }

/* Card hover */
.ist-page .ist-card:hover { transform: translateY(-8px); border-color: #8fcdd2; box-shadow: 0 28px 54px rgba(25,94,105,.24); }
.ist-page .ist-card:hover .ist-card__body::before { opacity: 1; }
.ist-page .ist-card:hover h3 { color: #195e69; }

/* Image hover */
.ist-page .ist-card__img:hover img { transform: scale(1.1); }
.ist-page .ist-card__img:hover::before { opacity: 1; }
.ist-page .ist-card__img:hover::after { opacity: 1; transform: translate(0, 0); }

/* Tablet */
@media (max-width: 1024px) {
    .ist-page .ist-list { gap: 32px; }
    .ist-page .ist-card { grid-template-columns: 38% minmax(0, 1fr); }
    .ist-page .ist-card__body { padding: 24px 22px; }
    .ist-page .ist-card__btn { min-width: 0; }
}

/* Mobile */
@media (max-width: 767px) {
    .ist-page .ist-services { padding: 48px 0; }
    .ist-page .ist-heading { margin-bottom: 30px; }
    .ist-page .ist-heading h2 { font-size: 27px; }
    .ist-page .ist-heading p { font-size: 16px; }
    .ist-page .ist-list { gap: 24px; }
    .ist-page .ist-card { grid-template-columns: minmax(0, 1fr); }
    .ist-page .ist-card__img { min-height: 0; aspect-ratio: 16 / 10; }
    .ist-page .ist-card__body { padding: 22px; }
    .ist-page .ist-card__btn { align-self: stretch; }
}

@media (prefers-reduced-motion: reduce) {
    .ist-page .ist-card, .ist-page .ist-card *, .ist-page .ist-card *::before, .ist-page .ist-card *::after { transition: none !important; }
}
</style>

<main class="ist-page">

    <!-- Services -->
    <section class="ist-services">
        <div class="ist-container">
            <div class="ist-heading">
                <h2 class="fs-38 fw-7 black-text mb-10">Comprehensive Testing Services for Better Software Performance</h2>
                <p>From test automation and functional validation to AI-powered testing, IndigeneTech helps Indigenous-owned businesses, community organizations, and enterprises improve software quality, minimize risks, and build reliable digital solutions that support their evolving needs.</p>
            </div>
            <div class="ist-list">
                <article class="ist-card">
                    <div class="ist-card__img">
                        <img src="https://staging.indigenetech.ca/wp-content/uploads/2026/11/Test-Automation-img.webp" alt="Test Automation" loading="lazy">
                    </div>
                    <div class="ist-card__body">
                        <h3>Test Automation</h3>
                        <p>Automate repetitive testing activities to reduce manual effort, detect defects earlier, and improve software quality. Support Indigenous businesses and community organizations in managing technology more efficiently while controlling testing costs.</p>
                        <span class="ist-card__btn">Learn more about Test Automation<i aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></i></span>
                    </div>
                </article>

                <article class="ist-card">
                    <div class="ist-card__img">
                        <img src="https://staging.indigenetech.ca/wp-content/uploads/2026/11/Functional-Testing-img.webp" alt="Functional Testing" loading="lazy">
                    </div>
                    <div class="ist-card__body">
                        <h3>Functional Testing</h3>
                        <p>Validate website features, application workflows, and business system functionality to ensure everything works as expected. Deliver reliable digital experiences that meet the operational needs of Indigenous enterprises, nonprofits, and community organizations.</p>
                        <span class="ist-card__btn">Learn more about Functional Testing<i aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></i></span>
                    </div>
                </article>

                <article class="ist-card">
                    <div class="ist-card__img">
                        <img src="https://staging.indigenetech.ca/wp-content/uploads/2026/11/Performance-Testing-img.webp" alt="Performance Testing" loading="lazy">
                    </div>
                    <div class="ist-card__body">
                        <h3>Performance Testing</h3>
                        <p>Evaluate application speed, stability, and scalability under varying workloads. Help Indigenous businesses, educational institutions, and community organizations maintain reliable digital services as user traffic grows and operational demands become more complex.</p>
                        <span class="ist-card__btn">Learn more about Performance Testing<i aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></i></span>
                    </div>
                </article>

                <article class="ist-card">
                    <div class="ist-card__img">
                        <img src="https://staging.indigenetech.ca/wp-content/uploads/2026/11/Enterprise-Resource-Planning-ERP-Testing.webp" alt="Enterprise Resource Planning (ERP) Testing" loading="lazy">
                    </div>
                    <div class="ist-card__body">
                        <h3>Enterprise Resource Planning (ERP) Testing</h3>
                        <p>Validate ERP platforms, system integrations, and business workflows to ensure accurate operations across finance, HR, inventory, and other departments. Support Indigenous enterprises and community institutions with dependable business systems.</p>
                        <span class="ist-card__btn">Learn more about ERP Testing<i aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></i></span>
                    </div>
                </article>

                <article class="ist-card">
                    <div class="ist-card__img">
                        <img src="https://staging.indigenetech.ca/wp-content/uploads/2026/11/Test-Advisory-img.webp" alt="Test Advisory" loading="lazy">
                    </div>
                    <div class="ist-card__body">
                        <h3>Test Advisory</h3>
                        <p>Assess existing quality assurance practices, identify testing gaps, and develop practical strategies aligned with organizational objectives. Help Indigenous businesses, tribal organizations, and nonprofits strengthen software quality and support long-term digital growth.</p>
                        <span class="ist-card__btn">Learn more about Test Advisory<i aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></i></span>
                    </div>
                </article>

                <article class="ist-card">
                    <div class="ist-card__img">
                        <img src="https://staging.indigenetech.ca/wp-content/uploads/2026/11/Accessibility-Testing-img.webp" alt="Accessibility Testing" loading="lazy">
                    </div>
                    <div class="ist-card__body">
                        <h3>Accessibility Testing</h3>
                        <p>Evaluate websites and applications against WCAG accessibility standards to identify barriers and improve usability. Help Indigenous organizations, educational institutions, and public service providers create inclusive digital experiences for people of all abilities.</p>
                        <span class="ist-card__btn">Learn more about Accessibility Testing<i aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></i></span>
                    </div>
                </article>

                <article class="ist-card">
                    <div class="ist-card__img">
                        <img src="https://staging.indigenetech.ca/wp-content/uploads/2026/11/Content-Migration-and-QA-img.webp" alt="Content Migration and QA" loading="lazy">
                    </div>
                    <div class="ist-card__body">
                        <h3>Content Migration and QA</h3>
                        <p>Manage website content migration while verifying links, images, formatting, and information accuracy. Help Indigenous businesses, cultural institutions, and community organizations preserve valuable digital resources during platform upgrades and website transitions.</p>
                        <span class="ist-card__btn">Learn more about Content Migration<i aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></i></span>
                    </div>
                </article>

                <article class="ist-card">
                    <div class="ist-card__img">
                        <img src="https://staging.indigenetech.ca/wp-content/uploads/2026/11/User-Acceptance-Testing-img.webp" alt="User Acceptance Testing" loading="lazy">
                    </div>
                    <div class="ist-card__body">
                        <h3>User Acceptance Testing</h3>
                        <p>Validate digital solutions through real-world scenarios, user feedback, and business workflow assessments. Ensure new systems meet user expectations and operational requirements before deployment across Indigenous businesses and community organizations.</p>
                        <span class="ist-card__btn">Learn more about User Acceptance Testing<i aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></i></span>
                    </div>
                </article>

                <article class="ist-card">
                    <div class="ist-card__img">
                        <img src="https://staging.indigenetech.ca/wp-content/uploads/2026/11/AI-Powered-Testing-Services-img.webp" alt="AI-Powered Testing Services" loading="lazy">
                    </div>
                    <div class="ist-card__body">
                        <h3>AI-Powered Testing Services</h3>
                        <p>Improve quality assurance with AI-driven testing that automates repetitive tasks, detects potential defects, analyzes application behavior, and expands test coverage. Help Indigenous enterprises and community organizations reduce manual effort and improve software reliability.</p>
                        <span class="ist-card__btn">Learn more about AI-Powered Testing<i aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></i></span>
                    </div>
                </article>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>
