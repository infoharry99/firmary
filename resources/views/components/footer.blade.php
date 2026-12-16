<footer class="bg-surface border-t border-outline py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-5 lg:px-6 flex flex-col gap-10 lg:gap-12">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
            <div class="md:col-span-4 flex flex-col gap-4">
                <span class="font-headline text-headline-md text-primary uppercase">Firmery</span>
                <p class="font-body text-body-sm text-muted max-w-xs">Specialist business automation consultancy helping UK accountancy practices identify time leakage and prioritise practical workflow improvements.</p>
                <div class="flex items-center gap-3 pt-1">
                    <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" aria-label="Firmery on LinkedIn" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-surface-elevated border border-outline text-on-surface hover:border-primary transition-colors duration-state-change">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"></path></svg>
                    </a>
                    <a href="https://x.com" target="_blank" rel="noopener noreferrer" aria-label="Firmery on X" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-surface-elevated border border-outline text-on-surface hover:border-primary transition-colors duration-state-change">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"></path></svg>
                    </a>
                </div>
            </div>

            <div class="md:col-span-2 flex flex-col gap-3">
                <span class="font-body text-label-sm uppercase text-on-surface">Navigation</span>
                <ul class="flex flex-col gap-2">
                    <li><a href="{{ route('home') }}" class="text-body-sm text-muted hover:text-on-surface">Home</a></li>
                    <li><a href="{{ route('about') }}" class="text-body-sm text-muted hover:text-on-surface">About Firmery</a></li>
                    <li><a href="{{ route('how-it-works') }}" class="text-body-sm text-muted hover:text-on-surface">How It Works</a></li>
                    <li><a href="{{ route('pricing') }}" class="text-body-sm text-muted hover:text-on-surface">Pricing</a></li>
                    <li><a href="{{ route('insights.index') }}" class="text-body-sm text-muted hover:text-on-surface">Insights</a></li>
                </ul>
            </div>

            <div class="md:col-span-3 flex flex-col gap-3">
                <span class="font-body text-label-sm uppercase text-on-surface">Services</span>
                <ul class="flex flex-col gap-2">
                    <li><a href="{{ route('audit') }}" class="text-body-sm text-muted hover:text-on-surface">Practice Automation Audit</a></li>
                    <li><a href="{{ route('services') }}" class="text-body-sm text-muted hover:text-on-surface">Workflow Assessment</a></li>
                    <li><a href="{{ route('services') }}" class="text-body-sm text-muted hover:text-on-surface">Hours-Leakage Analysis</a></li>
                    <li><a href="{{ route('services') }}" class="text-body-sm text-muted hover:text-on-surface">Automation Roadmap</a></li>
                    <li><a href="{{ route('calculator') }}" class="text-body-sm text-muted hover:text-on-surface">Hours Audit Calculator</a></li>
                    <li><a href="{{ route('discovery-call') }}" class="text-body-sm text-muted hover:text-on-surface">Book a Discovery Call</a></li>
                </ul>
            </div>

            <div class="md:col-span-3 flex flex-col gap-3">
                <span class="font-body text-label-sm uppercase text-on-surface">Contact</span>
                <ul class="flex flex-col gap-2">
                    <li><span class="font-body text-body-sm text-on-surface tabular-nums">020 4600 7602</span></li>
                    <li><a href="mailto:azeem@firmery.co.uk" class="text-body-sm text-rust-action hover:underline">azeem@firmery.co.uk</a></li>
                    <li><span class="font-body text-body-sm text-muted">firmery.co.uk</span></li>
                    <li><span class="font-body text-body-sm text-muted">Mon–Fri, 9 AM–6 PM UK time</span></li>
                </ul>
            </div>
        </div>

        <div class="border-t border-outline pt-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <span class="font-body text-body-sm text-muted">© {{ date('Y') }} Azeem Automations Ltd. trading as Firmery. All rights reserved.</span>
            <div class="flex flex-wrap items-center gap-6">
                <a href="{{ route('privacy') }}" class="text-body-sm text-muted hover:text-on-surface">Privacy Policy</a>
                <a href="{{ route('terms') }}" class="text-body-sm text-muted hover:text-on-surface">Terms &amp; Conditions</a>
                <a href="{{ route('cookies') }}" class="text-body-sm text-muted hover:text-on-surface">Cookie Policy</a>
            </div>
        </div>
    </div>
</footer>
