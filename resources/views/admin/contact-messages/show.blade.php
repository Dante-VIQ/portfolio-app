
<x-layouts::app :title="__('View enquiry')">
    <div class="mx-auto flex max-w-4xl flex-col gap-6 p-4 md:p-8">

        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <a href="{{ route('admin.contact-messages.index') }}"
                    class="text-sm text-neutral-500 hover:text-neutral-900 dark:hover:text-white">
                    ← Back to inbox
                </a>

                <h1 class="mt-4 text-2xl font-semibold">{{ $message->subject }}</h1>
            </div>

            <span class="rounded-full px-3 py-1 text-sm
                {{ $message->is_read
                    ? 'bg-neutral-100 text-neutral-600 dark:bg-neutral-800 dark:text-neutral-300'
                    : 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-400' }}">
                {{ $message->is_read ? 'Read' : 'Unread' }}
            </span>
        </div>

        <div class="rounded-xl border border-neutral-200 p-6 dark:border-neutral-700">
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <p class="text-xs uppercase tracking-wide text-neutral-500">Sender</p>
                    <p class="mt-1 font-medium">{{ $message->name }}</p>
                </div>

                <div>
                    <p class="text-xs uppercase tracking-wide text-neutral-500">Email</p>
                    <a href="mailto:{{ $message->email }}"
                        class="mt-1 inline-block text-blue-600 hover:underline dark:text-blue-400">
                        {{ $message->email }}
                    </a>
                </div>

                <div>
                    <p class="text-xs uppercase tracking-wide text-neutral-500">Enquiry type</p>
                    <p class="mt-1 capitalize">{{ $message->enquiry_type }}</p>
                </div>

                <div>
                    <p class="text-xs uppercase tracking-wide text-neutral-500">Received</p>
                    <p class="mt-1">{{ $message->created_at->format('d M Y, H:i') }}</p>
                </div>
            </div>

            <div class="mt-8 border-t border-neutral-200 pt-6 dark:border-neutral-700">
                <p class="mb-3 text-xs uppercase tracking-wide text-neutral-500">Message</p>
                <div class="whitespace-pre-wrap leading-7">{{ $message->message }}</div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <form method="POST"
                action="{{ route('admin.contact-messages.toggle-read', $message) }}">
                @csrf
                @method('PATCH')

                <button type="submit"
                    class="rounded-lg border border-neutral-300 px-4 py-2 text-sm font-medium hover:bg-neutral-100 dark:border-neutral-700 dark:hover:bg-neutral-800">
                    Mark as {{ $message->is_read ? 'unread' : 'read' }}
                </button>
            </form>

            <form method="POST"
                action="{{ route('admin.contact-messages.destroy', $message) }}"
                onsubmit="return confirm('Permanently delete this enquiry?')">
                @csrf
                @method('DELETE')

                <button type="submit"
                    class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">
                    Delete enquiry
                </button>
            </form>
        </div>
    </div>
</x-layouts::app>
