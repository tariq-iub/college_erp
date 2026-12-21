<footer class="footer d-sm-flex align-items-center justify-content-between border-top bg-white px-4 py-3">
    <p class="mb-2 mb-sm-0 text-gray-9">
        &copy; {{ now()->year }} {{ app(\Modules\Settings\Services\SettingsService::class)->businessName() }}. All rights reserved.
    </p>
    <p class="mb-0 text-secondary">{{ setting('footer_text', 'Developed by Vision Technologies') }}</p>
</footer>
