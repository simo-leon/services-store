<x-shop::layouts :has-feature="false">
    <x-slot:title>
        @lang('simo-services::app.shop.reservations.review.title')
    </x-slot>

    <div class="mx-auto max-w-2xl px-4 py-10">
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">@lang('simo-services::app.shop.reservations.review.heading')</h1>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">{{ $reservation->reference }} · {{ $reservation->service_label }}</p>

            <form method="POST" action="{{ route('simo.reservations.review.store', ['reference' => $reservation->reference]) }}" class="mt-6 space-y-5">
                @csrf
                <div>
                    <label for="review_rating" class="block text-sm font-medium text-gray-900 dark:text-white">@lang('simo-services::app.shop.reservations.review.rating-label')</label>
                    <select name="review_rating" id="review_rating" required class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        @for ($rating = 5; $rating >= 1; $rating--)
                            <option value="{{ $rating }}" {{ (int) old('review_rating', $reservation->review_rating) === $rating ? 'selected' : '' }}>{{ trans('simo-services::app.shop.reservations.review.stars', ['count' => $rating]) }}</option>
                        @endfor
                    </select>
                </div>

                <div>
                    <label for="review_comment" class="block text-sm font-medium text-gray-900 dark:text-white">@lang('simo-services::app.shop.reservations.review.comment-label')</label>
                    <textarea name="review_comment" id="review_comment" rows="4" maxlength="1000" class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white">{{ old('review_comment', $reservation->review_comment) }}</textarea>
                </div>

                <button type="submit" class="rounded-md bg-amber-500 px-4 py-3 text-sm font-semibold text-white hover:bg-amber-600">@lang('simo-services::app.shop.reservations.review.submit')</button>
            </form>
        </div>
    </div>
</x-shop::layouts>
