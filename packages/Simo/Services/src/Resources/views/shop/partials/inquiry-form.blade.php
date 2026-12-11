<section class="mt-12 overflow-hidden rounded-2xl border border-amber-200 bg-amber-50 dark:border-amber-800 dark:bg-amber-950/40 md:mt-16">
    <div class="p-6 md:p-8">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
            @lang('simo-services::app.shop.hub.inquiry-title')
        </h2>

        <p class="mt-3 max-w-2xl text-base text-gray-600 dark:text-gray-300">
            @lang('simo-services::app.shop.hub.inquiry-subtitle')
        </p>

        @if (session('inquiry_success'))
            <div class="mt-6 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800 dark:border-green-700 dark:bg-green-900/30 dark:text-green-200">
                {{ session('inquiry_success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800 dark:border-red-700 dark:bg-red-900/30 dark:text-red-200">
                <ul class="list-disc ps-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('simo.inquiries.store') }}" class="mt-6 grid gap-4 md:grid-cols-3">
            @csrf

            <div>
                <label for="inquiry-name" class="block text-sm font-medium text-gray-900 dark:text-white">
                    @lang('simo-services::app.shop.inquiries.form.name')
                </label>
                <input type="text" name="name" id="inquiry-name" required maxlength="100" value="{{ old('name') }}" class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
            </div>

            <div>
                <label for="inquiry-phone" class="block text-sm font-medium text-gray-900 dark:text-white">
                    @lang('simo-services::app.shop.inquiries.form.phone')
                </label>
                <input type="tel" name="phone" id="inquiry-phone" required placeholder="06XXXXXXXX" inputmode="tel" pattern="(\+212|0)(6|7)[0-9]{8}" maxlength="13" value="{{ old('phone') }}" class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
            </div>

            <div class="md:col-span-1">
                <label for="inquiry-question" class="block text-sm font-medium text-gray-900 dark:text-white">
                    @lang('simo-services::app.shop.inquiries.form.question')
                </label>
                <textarea name="question" id="inquiry-question" required rows="3" maxlength="1000" placeholder="@lang('simo-services::app.shop.inquiries.form.question-placeholder')" class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white">{{ old('question') }}</textarea>
            </div>

            <div class="md:col-span-3">
                <button type="submit" class="rounded-md bg-amber-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-amber-600">
                    @lang('simo-services::app.shop.inquiries.form.submit')
                </button>

                <span class="ms-3 text-sm text-gray-600 dark:text-gray-300">
                    @lang('simo-services::app.shop.hub.inquiry-whatsapp')
                    @include('simo-services::shop.partials.whatsapp-button')
                </span>
            </div>
        </form>
    </div>
</section>
